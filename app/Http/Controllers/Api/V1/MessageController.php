<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Events\MessageSent;
use App\Http\Resources\MessageResource;
use App\Models\Tenant\Conversation;
use App\Models\Tenant\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

/**
 * @group ۸) پیام‌ها
 *
 * خواندن و ارسالِ پیام درونِ یک گفتگو.
 *
 * @authenticated
 */
class MessageController extends ApiController
{
    /**
     * فهرستِ پیام‌های یک گفتگو
     *
     * پیام‌ها از تازه به قدیم صفحه‌بندی می‌شوند.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @queryParam page integer شمارهٔ صفحه. Example: 1
     *
     * @response 200 {"success":true,"message":"پیام‌های گفتگو.","data":[{"id":10,"type":"text","body":"سلام","sender":{"id":2,"full_name":"سارا"}}],"meta":{"current_page":1,"last_page":1,"per_page":30,"total":1}}
     */
    public function index(Conversation $conversation): JsonResponse
    {
        $this->authorizeMember($conversation);

        $messages = $conversation->messages()
            ->with('sender')
            ->latest()
            ->paginate(30);

        return $this->paginated('پیام‌های گفتگو.', $messages, MessageResource::collection($messages));
    }

    /**
     * ارسالِ پیام
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @bodyParam type string نوعِ پیام (text/image/video/file/voice/emoji). Example: text
     * @bodyParam body string required متنِ پیام (یا کپشن برای رسانه). Example: سلام، جلسه ساعت ۱۰.
     * @bodyParam reply_to_id integer پاسخ به یک پیامِ مشخص. Example: 8
     *
     * @response 201 {"success":true,"message":"پیام ارسال شد.","data":{"id":11,"type":"text","body":"سلام، جلسه ساعت ۱۰."}}
     */
    public function store(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeMember($conversation);

        $data = $request->validate([
            'type' => ['nullable', 'in:text,image,video,file,voice,emoji'],
            'body' => ['required', 'string'],
            'reply_to_id' => ['nullable', 'integer'],
        ]);

        $message = $conversation->messages()->create([
            'sender_id' => auth('api')->id(),
            'type' => $data['type'] ?? 'text',
            'body' => $data['body'],
            'reply_to_id' => $data['reply_to_id'] ?? null,
        ]);

        // به‌روزرسانیِ نشانگرِ «آخرین پیامِ خوانده‌شده» برای فرستنده.
        $conversation->conversationMembers()
            ->where('user_id', auth('api')->id())
            ->update(['last_read_message_id' => $message->id]);

        // پخشِ بی‌درنگ روی WebSocket؛ خطا در پخش نباید ارسالِ پیام را بشکند.
        try {
            broadcast(new MessageSent($message->load('sender')));
        } catch (Throwable $e) {
            report($e);
        }

        return $this->created('پیام ارسال شد.', MessageResource::make($message->load('sender')));
    }

    /**
     * ویرایشِ پیام
     *
     * فقط فرستنده و فقط تا پیش از دیده‌شدنِ پیام می‌تواند آن را ویرایش کند.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @urlParam message integer required شناسهٔ پیام. Example: 11
     * @bodyParam body string required متنِ تازهٔ پیام. Example: متنِ اصلاح‌شده
     *
     * @response 200 {"success":true,"message":"پیام ویرایش شد."}
     * @response 403 scenario="دیده‌شده" {"success":false,"message":"پیامِ دیده‌شده قابلِ ویرایش نیست."}
     */
    public function update(Request $request, Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorizeMember($conversation);
        abort_unless($message->sender_id === auth('api')->id(), 403, 'فقط فرستنده می‌تواند پیام را ویرایش کند.');
        abort_if($message->readReceipts()->exists(), 403, 'پیامِ دیده‌شده قابلِ ویرایش نیست.');

        $data = $request->validate(['body' => ['required', 'string']]);
        $message->update(['body' => $data['body'], 'edited_at' => now()]);

        return $this->ok('پیام ویرایش شد.', MessageResource::make($message->load('sender')));
    }

    /**
     * حذفِ پیام
     *
     * فرستنده تا پیش از دیده‌شدن، یا مدیرِ میزکار در هر زمان.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @urlParam message integer required شناسهٔ پیام. Example: 11
     *
     * @response 200 {"success":true,"message":"پیام حذف شد."}
     */
    public function destroy(Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorizeMember($conversation);

        $user = auth('api')->user();
        $isOwnerAdmin = in_array($user->role, ['owner', 'admin'], true);
        $isUnseenSender = $message->sender_id === $user->id && ! $message->readReceipts()->exists();

        abort_unless($isOwnerAdmin || $isUnseenSender, 403, 'اجازهٔ حذفِ این پیام را ندارید.');
        $message->delete();

        return $this->ok('پیام حذف شد.');
    }

    /**
     * ثبتِ رسیدِ خواندن
     *
     * پیام را برای کاربرِ جاری «خوانده‌شده» علامت می‌زند.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @urlParam message integer required شناسهٔ پیام. Example: 11
     *
     * @response 200 {"success":true,"message":"رسیدِ خواندن ثبت شد."}
     */
    public function markRead(Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorizeMember($conversation);

        $message->readReceipts()->firstOrCreate(
            ['user_id' => auth('api')->id()],
            ['read_at' => now()],
        );

        $conversation->conversationMembers()
            ->where('user_id', auth('api')->id())
            ->update(['last_read_message_id' => $message->id]);

        return $this->ok('رسیدِ خواندن ثبت شد.');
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
