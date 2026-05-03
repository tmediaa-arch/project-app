<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Events\MessageSent;
use App\Http\Resources\ConversationResource;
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
        $conversations = auth('api')->user()->conversations()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->withCount('conversationMembers')
            ->with('members', 'pinnedMessage.sender', 'pinnedMessage.attachments')
            ->latest('conversations.created_at')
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
