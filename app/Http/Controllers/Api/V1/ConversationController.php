<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Events\MessageSent;
use App\Http\Resources\ConversationResource;
use App\Http\Resources\MessageResource;
use App\Models\Tenant\Conversation;
use App\Models\Tenant\OnlineMeeting;
use App\Services\AlocomService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Throwable;

/**
 * @group ۷) گفتگوها
 *
 * مدیریتِ گفتگوها (چتِ دونفره، گروه و کانال). کاربر فقط گفتگوهایی را
 * می‌بیند که عضوِ آن‌هاست.
 *
 * @authenticated
 */
class ConversationController extends ApiController
{
    /**
     * فهرستِ گفتگوها
     *
     * @queryParam type string فیلتر بر اساس نوع (direct/group/channel). Example: group
     * @queryParam page integer شمارهٔ صفحه. Example: 1
     *
     * @response 200 {"success":true,"message":"فهرستِ گفتگوها.","data":[{"id":1,"type":"group","title":"تیمِ محصول"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(Request $request): JsonResponse
    {
        $userId = (int) auth('api')->id();

        $conversations = auth('api')->user()->conversations()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->withCount('conversationMembers')
            ->with('members', 'pinnedMessage.sender', 'pinnedMessage.attachments', 'latestMessage.sender')
            ->withCount(['messages as unread_count' => function ($q) use ($userId): void {
                $q->where('sender_id', '!=', $userId)
                    ->whereRaw('messages.id > COALESCE((select last_read_message_id from conversation_members
                        where conversation_members.conversation_id = messages.conversation_id
                        and conversation_members.user_id = ?), 0)', [$userId]);
            }])
            ->latest('conversations.updated_at')
            ->paginate(20);

        return $this->paginated('فهرستِ گفتگوها.', $conversations, ConversationResource::collection($conversations));
    }

    /**
     * ساختِ گفتگو
     *
     * @bodyParam type string required نوعِ گفتگو (direct/group/channel). Example: group
     * @bodyParam title string عنوان (برای گروه و کانال). Example: تیمِ محصول
     * @bodyParam member_ids integer[] شناسهٔ اعضای اولیه. Example: [2,3]
     *
     * @response 201 {"success":true,"message":"گفتگو ساخته شد.","data":{"id":1,"type":"group","title":"تیمِ محصول"}}
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:direct,group,channel'],
            'title' => ['nullable', 'string', 'max:255'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer'],
        ]);

        // مهمان مجاز به ساختِ گروه/کانال نیست (§۶.۶).
        if ($data['type'] !== 'direct') {
            $this->assertNotGuest('کاربرِ مهمان نمی‌تواند گروه یا کانال بسازد.');
        }

        $user = auth('api')->user();

        $conversation = Conversation::create([
            'type' => $data['type'],
            'title' => $data['title'] ?? null,
            'creator_id' => $user->id,
        ]);

        $memberIds = collect($data['member_ids'] ?? [])->push($user->id)->unique();
        foreach ($memberIds as $memberId) {
            $conversation->conversationMembers()->create([
                'user_id' => $memberId,
                'role' => $memberId === $user->id ? 'admin' : 'member',
                'joined_at' => now(),
            ]);
        }

        return $this->created('گفتگو ساخته شد.', ConversationResource::make($conversation));
    }

    /**
     * ویرایشِ گفتگو
     *
     * فقط عنوان (و آیکن) را برای گروه/کانال تغییر می‌دهد. نوع و سازنده
     * تغییرناپذیرند.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @bodyParam title string عنوانِ تازه. Example: تیمِ بازطراحی
     *
     * @response 200 {"success":true,"message":"گفتگو به‌روزرسانی شد."}
     */
    public function update(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeMember($conversation);

        $data = $request->validate([
            'title' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $conversation->update($data);

        return $this->ok('گفتگو به‌روزرسانی شد.', ConversationResource::make($conversation->load('members')));
    }

    /**
     * نمایشِ یک گفتگو
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ گفتگو.","data":{"id":1,"type":"group","title":"تیمِ محصول"}}
     * @response 403 {"success":false,"message":"به این گفتگو دسترسی ندارید."}
     */
    public function show(Conversation $conversation): JsonResponse
    {
        $this->authorizeMember($conversation);

        return $this->ok('جزئیاتِ گفتگو.', ConversationResource::make(
            $conversation->loadCount('conversationMembers')
                ->load('members', 'pinnedMessage.sender', 'pinnedMessage.attachments'),
        ));
    }

    /**
     * شروع یا پیوستن به تماسِ صوتی/تصویری
     *
     * یک رویدادِ تماس روی سرویسِ الوکام می‌سازد (یا رویدادِ فعالِ موجود را
     * می‌یابد) و برای کاربرِ جاری «لینکِ ورودِ مستقیم» برمی‌گرداند. تماس
     * بیرون از اپلیکیشن و روی دامنهٔ الوکام اجرا می‌شود.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     *
     * @response 200 {"success":true,"message":"لینکِ ورود به تماس آماده است.","data":{"link":"https://class.kavano.org/..."}}
     * @response 503 {"success":false,"message":"سرویسِ تماسِ الوکام پیکربندی نشده است."}
     */
    public function call(Conversation $conversation, AlocomService $alocom): JsonResponse
    {
        $this->authorizeMember($conversation);

        if (! $alocom->isConfigured()) {
            return $this->fail('سرویسِ تماسِ الوکام پیکربندی نشده است.', 503);
        }

        $user = auth('api')->user();

        try {
            $meeting = OnlineMeeting::where('conversation_id', $conversation->id)
                ->where('status', 'active')
                ->latest()
                ->first();

            if (! $meeting) {
                $title = $conversation->title ?: ('گفتگوی #' . $conversation->id);
                $event = $alocom->createEvent($title, 'mz-conv-' . $conversation->id . '-' . Str::lower(Str::random(8)));

                $meeting = OnlineMeeting::create([
                    'conversation_id' => $conversation->id,
                    'starter_id' => $user->id,
                    'room_token' => (string) $event['id'],
                    'status' => 'active',
                    'started_at' => now(),
                ]);

                $callMessage = $conversation->messages()->create([
                    'sender_id' => $user->id,
                    'type' => 'call',
                    'body' => 'تماسِ صوتی/تصویری آغاز شد.',
                ]);

                try {
                    broadcast(new MessageSent($callMessage->load('sender')));
                } catch (Throwable $broadcastError) {
                    report($broadcastError);
                }
            }

            $link = $alocom->registerUser(
                $meeting->room_token,
                (string) ($user->first_name ?: 'کاربر'),
                (string) ($user->last_name ?: ''),
                'mz-' . $user->id,
                $meeting->starter_id === $user->id ? 'teacher' : 'participant',
            );
        } catch (Throwable $e) {
            report($e);

            return $this->fail('اتصال به سرویسِ تماسِ الوکام ناموفق بود.', 502);
        }

        return $this->ok('لینکِ ورود به تماس آماده است.', ['link' => $link]);
    }

    /**
     * تغییرِ نقشِ یک عضو در گفتگو
     *
     * فقط ادمینِ گفتگو/کانال یا مدیرِ میزکار می‌تواند نقش را تغییر دهد.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @urlParam user integer required شناسهٔ عضو. Example: 4
     * @bodyParam role string required نقشِ تازه (admin/member). Example: admin
     */
    public function setMemberRole(Request $request, Conversation $conversation, int $user): JsonResponse
    {
        $this->authorizeMember($conversation);
        $this->authorizeManageMembers($conversation);

        $data = $request->validate([
            'role' => ['required', 'in:admin,member'],
        ]);

        $exists = $conversation->conversationMembers()
            ->where('user_id', $user)
            ->update(['role' => $data['role']]);

        abort_if($exists === 0, 404, 'این کاربر عضوِ این گفتگو نیست.');

        return $this->ok('نقشِ عضو به‌روزرسانی شد.');
    }

    /**
     * افزودنِ عضو به گفتگو
     */
    public function addMember(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeMember($conversation);
        $this->authorizeManageMembers($conversation);

        $data = $request->validate(['user_id' => ['required', 'integer']]);

        $already = $conversation->conversationMembers()->where('user_id', $data['user_id'])->exists();
        abort_if($already, 422, 'این کاربر پیش‌تر عضو است.');

        $conversation->conversationMembers()->create([
            'user_id' => $data['user_id'],
            'role' => 'member',
            'joined_at' => now(),
        ]);

        return $this->created('عضو افزوده شد.');
    }

    /**
     * حذفِ عضو از گفتگو
     */
    public function removeMember(Conversation $conversation, int $user): JsonResponse
    {
        $this->authorizeMember($conversation);
        $this->authorizeManageMembers($conversation);

        $conversation->conversationMembers()->where('user_id', $user)->delete();

        return $this->ok('عضو حذف شد.');
    }

    /**
     * تنظیمِ اعلانِ کاربرِ جاری برای این گفتگو
     *
     * @bodyParam notifications_enabled boolean required Example: false
     */
    public function setNotifications(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeMember($conversation);

        $data = $request->validate([
            'notifications_enabled' => ['required', 'boolean'],
        ]);

        $conversation->conversationMembers()
            ->where('user_id', auth('api')->id())
            ->update(['notifications_enabled' => $data['notifications_enabled']]);

        return $this->ok('تنظیمِ اعلان به‌روزرسانی شد.');
    }

    /**
     * گالریِ پیوست‌های گفتگو
     *
     * فهرستِ پیام‌های دارای ضمیمه — برای نمای رسانه/فایل‌های گفتگو.
     */
    public function attachments(Conversation $conversation): JsonResponse
    {
        $this->authorizeMember($conversation);

        $messages = $conversation->messages()
            ->whereHas('attachments')
            ->with(['sender', 'attachments'])
            ->latest()
            ->limit(60)
            ->get();

        return $this->ok('پیوست‌های گفتگو.', MessageResource::collection($messages)->resolve());
    }

    /** اطمینان از این‌که کاربرِ جاری اجازهٔ مدیریت اعضای گفتگو را دارد. */
    private function authorizeManageMembers(Conversation $conversation): void
    {
        $user = auth('api')->user();
        if (in_array($user->role, ['owner', 'admin'], true)) {
            return;
        }
        $isCreator = $conversation->creator_id === $user->id;
        $isAdmin = $conversation->members()
            ->whereKey($user->id)
            ->wherePivot('role', 'admin')
            ->exists();
        abort_unless($isCreator || $isAdmin, 403, 'برای مدیریتِ اعضای این گفتگو دسترسی ندارید.');
    }

    /** بررسیِ عضویتِ کاربرِ جاری در گفتگو. */
    private function authorizeMember(Conversation $conversation): void
    {
        abort_unless(
            $conversation->members()->whereKey(auth('api')->id())->exists(),
            403,
            'به این گفتگو دسترسی ندارید.',
        );
    }
}
