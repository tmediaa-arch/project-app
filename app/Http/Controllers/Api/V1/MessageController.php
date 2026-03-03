<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\MessageResource;
use App\Models\Tenant\Conversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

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

        return $this->created('پیام ارسال شد.', MessageResource::make($message->load('sender')));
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
