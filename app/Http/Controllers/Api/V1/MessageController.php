<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Events\MessageRead;
use App\Events\MessageSent;
use App\Http\Resources\MessageResource;
use App\Http\Resources\TaskResource;
use App\Models\Tenant\Conversation;
use App\Models\Tenant\Message;
use App\Models\Tenant\Project;
use App\Models\Tenant\Task;
use App\Services\PlanFeatureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
    public function index(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeMember($conversation);

        $messages = $conversation->messages()
            ->with('sender', 'attachments', 'replyTo.sender')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = '%' . trim((string) $request->string('q')) . '%';
                $query->where('body', 'like', $term);
            })
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            // پرش به تاریخ خاص (آیتم #4)
            ->when($request->filled('on_date'), function ($q) use ($request): void {
                $d = \Carbon\Carbon::parse((string) $request->string('on_date'));
                $q->whereBetween('created_at', [$d->copy()->startOfDay(), $d->copy()->endOfDay()]);
            })
            ->when($request->filled('before'), fn ($q) => $q->where('created_at', '<', $request->date('before')))
            ->when($request->filled('after'), fn ($q) => $q->where('created_at', '>', $request->date('after')))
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
        $this->authorizeCanPost($conversation);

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
     * ارسالِ پیامِ صوتی
     *
     * فایلِ صوتیِ ضبط‌شده در مرورگر را به‌عنوان پیامِ نوع voice ثبت می‌کند.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @bodyParam file file required فایلِ صوتی (webm/ogg/mp3/mp4/wav).
     * @bodyParam duration integer مدتِ صوت بر حسبِ ثانیه. Example: 8
     *
     * @response 201 {"success":true,"message":"پیامِ صوتی ارسال شد.","data":{"id":12,"type":"voice"}}
     */
    public function storeVoice(Request $request, Conversation $conversation, PlanFeatureService $plans): JsonResponse
    {
        $this->authorizeMember($conversation);
        $this->authorizeCanPost($conversation);

        $data = $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimetypes:audio/webm,audio/ogg,audio/mpeg,audio/mp4,audio/wav,audio/x-wav,video/webm,video/mp4,video/ogg'],
            'duration' => ['nullable', 'integer', 'min:0', 'max:600'],
        ]);

        $file = $request->file('file');
        $size = (int) ($file?->getSize() ?: 0);

        if (! $plans->canAddBytes($size)) {
            return $this->fail('سهمیهٔ ذخیره‌سازیِ پلن پر است.', 402);
        }

        $path = $file->store('voice-messages', 'public');
        $plans->incrementStorage($size);

        $message = $conversation->messages()->create([
            'sender_id' => auth('api')->id(),
            'type' => 'voice',
            'body' => isset($data['duration']) ? ('پیامِ صوتی · ' . $data['duration'] . ' ثانیه') : 'پیامِ صوتی',
        ]);

        $message->attachments()->create([
            'uploader_id' => auth('api')->id(),
            'disk' => 'public',
            'path' => $path,
            'original_name' => $file->getClientOriginalName() ?: 'voice.webm',
            'mime_type' => $file->getClientMimeType(),
            'size_bytes' => $file->getSize() ?: 0,
        ]);

        $conversation->conversationMembers()
            ->where('user_id', auth('api')->id())
            ->update(['last_read_message_id' => $message->id]);

        try {
            broadcast(new MessageSent($message->load('sender', 'attachments')));
        } catch (Throwable $e) {
            report($e);
        }

        return $this->created('پیامِ صوتی ارسال شد.', MessageResource::make($message->load('sender', 'attachments')));
    }

    /**
     * ارسالِ پیام با پیوستِ فایل/تصویر
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @bodyParam file file required فایل (تصویر/ویدئو/داک).
     * @bodyParam body string کپشن.
     * @bodyParam reply_to_id integer پاسخ به پیام.
     *
     * @response 201 {"success":true,"message":"پیوست ارسال شد."}
     */
    public function storeAttachment(Request $request, Conversation $conversation, PlanFeatureService $plans): JsonResponse
    {
        $this->authorizeMember($conversation);
        $this->authorizeCanPost($conversation);

        $data = $request->validate([
            'file' => ['required', 'file', 'max:20480'],
            'body' => ['nullable', 'string'],
            'reply_to_id' => ['nullable', 'integer'],
        ]);

        $file = $request->file('file');
        $size = (int) ($file?->getSize() ?: 0);
        $mime = $file->getClientMimeType();

        if (! $plans->canAddBytes($size)) {
            return $this->fail('سهمیهٔ ذخیره‌سازیِ پلن پر است.', 402);
        }

        $type = match (true) {
            str_starts_with($mime, 'image/') => 'image',
            str_starts_with($mime, 'video/') => 'video',
            str_starts_with($mime, 'audio/') => 'voice',
            default => 'file',
        };

        $path = $file->store('chat-attachments', 'public');
        $plans->incrementStorage($size);

        $message = $conversation->messages()->create([
            'sender_id' => auth('api')->id(),
            'type' => $type,
            'body' => $data['body'] ?? $file->getClientOriginalName(),
            'reply_to_id' => $data['reply_to_id'] ?? null,
        ]);

        $message->attachments()->create([
            'uploader_id' => auth('api')->id(),
            'disk' => 'public',
            'path' => $path,
            'original_name' => $file->getClientOriginalName() ?: 'file',
            'mime_type' => $mime,
            'size_bytes' => $file->getSize() ?: 0,
        ]);

        $conversation->conversationMembers()
            ->where('user_id', auth('api')->id())
            ->update(['last_read_message_id' => $message->id]);

        try {
            broadcast(new MessageSent($message->load('sender', 'attachments', 'replyTo.sender')));
        } catch (Throwable $e) {
            report($e);
        }

        return $this->created('پیوست ارسال شد.', MessageResource::make($message->load('sender', 'attachments', 'replyTo.sender')));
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
     * پیام و همهٔ پیام‌های پیش از آن را برای کاربرِ جاری «خوانده‌شده»
     * علامت می‌زند و رویدادِ خواندن را بی‌درنگ پخش می‌کند.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @urlParam message integer required شناسهٔ پیام. Example: 11
     *
     * @response 200 {"success":true,"message":"رسیدِ خواندن ثبت شد."}
     */
    public function markRead(Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorizeMember($conversation);
        abort_unless($message->conversation_id === $conversation->id, 404, 'پیام در این گفتگو نیست.');

        $userId = auth('api')->id();

        $message->readReceipts()->firstOrCreate(
            ['user_id' => $userId],
            ['read_at' => now()],
        );

        $conversation->conversationMembers()
            ->where('user_id', $userId)
            ->where(fn ($q) => $q->whereNull('last_read_message_id')->orWhere('last_read_message_id', '<', $message->id))
            ->update(['last_read_message_id' => $message->id]);

        try {
            broadcast(new MessageRead($conversation->id, (int) $userId, (int) $message->id));
        } catch (Throwable $e) {
            report($e);
        }

        return $this->ok('رسیدِ خواندن ثبت شد.');
    }

    /**
     * سنجاق‌کردنِ پیام
     *
     * پیام را به‌عنوان پیامِ سنجاق‌شدهٔ گفتگو تنظیم می‌کند (جایگزینِ قبلی).
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @urlParam message integer required شناسهٔ پیام. Example: 11
     *
     * @response 200 {"success":true,"message":"پیام سنجاق شد."}
     */
    public function pin(Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorizeMember($conversation);
        abort_unless($message->conversation_id === $conversation->id, 404, 'پیام در این گفتگو نیست.');

        $conversation->update(['pinned_message_id' => $message->id]);

        return $this->ok('پیام سنجاق شد.', MessageResource::make($message->load('sender', 'attachments')));
    }

    /**
     * برداشتنِ سنجاقِ پیام
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     *
     * @response 200 {"success":true,"message":"سنجاقِ پیام برداشته شد."}
     */
    public function unpin(Conversation $conversation): JsonResponse
    {
        $this->authorizeMember($conversation);

        $conversation->update(['pinned_message_id' => null]);

        return $this->ok('سنجاقِ پیام برداشته شد.');
    }

    /**
     * تبدیلِ پیام به وظیفه
     *
     * از متنِ پیام یک وظیفهٔ تازه در پروژهٔ انتخاب‌شده می‌سازد.
     *
     * @urlParam conversation integer required شناسهٔ گفتگو. Example: 1
     * @urlParam message integer required شناسهٔ پیام. Example: 11
     * @bodyParam project_id integer required پروژهٔ مقصد. Example: 3
     * @bodyParam title string عنوانِ وظیفه (پیش‌فرض: بخشی از متنِ پیام). Example: پیگیریِ جلسه
     * @bodyParam assignee_ids integer[] شناسهٔ مسئولانِ وظیفه. Example: [2]
     * @bodyParam due_at string مهلتِ انجام. Example: 2026-06-01
     *
     * @response 201 {"success":true,"message":"وظیفه از پیام ساخته شد.","data":{"id":40,"title":"پیگیریِ جلسه"}}
     */
    public function toTask(Request $request, Conversation $conversation, Message $message): JsonResponse
    {
        $this->authorizeMember($conversation);
        abort_unless($message->conversation_id === $conversation->id, 404, 'پیام در این گفتگو نیست.');

        $data = $request->validate([
            'project_id' => ['required', 'integer'],
            'title' => ['nullable', 'string', 'max:255'],
            'assignee_ids' => ['nullable', 'array'],
            'assignee_ids.*' => ['integer'],
            'due_at' => ['nullable', 'date'],
        ]);

        $project = Project::findOrFail($data['project_id']);
        abort_unless(
            $project->members()->whereKey(auth('api')->id())->exists(),
            403,
            'به این پروژه دسترسی ندارید.',
        );

        $assigneeIds = $data['assignee_ids'] ?? [];
        $title = $data['title'] ?? Str::limit(trim((string) $message->body), 80, '');
        if ($title === '') {
            $title = 'وظیفه از پیامِ چت';
        }

        $task = Task::create([
            'project_id' => $project->id,
            'creator_id' => auth('api')->id(),
            'title' => $title,
            'description' => $message->body,
            'due_at' => $data['due_at'] ?? null,
            'state' => $assigneeIds === [] ? 'unassigned' : 'active',
            'is_shared' => count($assigneeIds) > 1,
        ]);

        foreach ($assigneeIds as $userId) {
            $task->taskAssignees()->create([
                'user_id' => $userId,
                'role' => 'assignee',
                'assigned_at' => now(),
            ]);
        }

        return $this->created('وظیفه از پیام ساخته شد.', TaskResource::make($task->load('creator', 'assignees')));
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

    /**
     * بررسیِ مجازبودنِ ارسالِ پیام.
     *
     * در کانال‌ها فقط مدیرانِ کانال (یا مدیرِ میزکار) می‌توانند پیام بفرستند؛
     * در گفتگوهای دیگر هر عضوی مجاز است.
     */
    private function authorizeCanPost(Conversation $conversation): void
    {
        if ($conversation->type !== 'channel') {
            return;
        }

        $user = auth('api')->user();
        $isWorkspaceAdmin = in_array($user->role, ['owner', 'admin'], true);
        $isChannelAdmin = $conversation->members()
            ->whereKey($user->id)
            ->wherePivot('role', 'admin')
            ->exists();

        abort_unless($isWorkspaceAdmin || $isChannelAdmin, 403, 'فقط مدیرانِ کانال می‌توانند پیام ارسال کنند.');
    }
}
