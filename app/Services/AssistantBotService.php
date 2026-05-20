<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant\Conversation;
use App\Models\Tenant\Message;
use App\Models\Tenant\User;

/**
 * سرویسِ بات دستیار — F-ASST-1.
 *
 * بات یک کاربرِ ویژه با پرچمِ `is_bot=true` است. هر کاربر یک گفتگوی direct
 * با بات دارد که در آن منشن‌ها و یادآورها به‌صورت پیامِ خودکار تحویل می‌شوند.
 */
class AssistantBotService
{
    /** ایجادِ کاربرِ بات در صورتِ نبود — یک‌بار در عمرِ هر مستأجر. */
    public function getOrCreateBot(): User
    {
        return User::firstOrCreate(
            ['is_bot' => true],
            [
                'first_name' => 'دستیار',
                'last_name' => 'مدیریت پروژه تدبیر',
                'mobile' => 'bot@mizito',
                'password' => bin2hex(random_bytes(32)), // غیرقابلِ ورود — رمزی تصادفی
                'role' => 'bot',
                'status' => 'active',
            ],
        );
    }

    /**
     * گفتگوی شخصیِ بات با یک کاربر — در صورتِ نبود ساخته می‌شود.
     */
    public function conversationFor(User $user): Conversation
    {
        $bot = $this->getOrCreateBot();

        // به‌دنبالِ یک گفتگوی direct که دقیقاً همین دو عضو را دارد می‌گردیم.
        $existing = Conversation::query()
            ->where('type', 'direct')
            ->whereHas('conversationMembers', fn ($q) => $q->where('user_id', $user->id))
            ->whereHas('conversationMembers', fn ($q) => $q->where('user_id', $bot->id))
            ->first();

        if ($existing) {
            return $existing;
        }

        $convo = Conversation::create([
            'type' => 'direct',
            'title' => null,
            'creator_id' => $bot->id,
        ]);

        $convo->conversationMembers()->createMany([
            ['user_id' => $bot->id, 'role' => 'member', 'joined_at' => now()],
            ['user_id' => $user->id, 'role' => 'member', 'joined_at' => now()],
        ]);

        // پیامِ خوش‌آمد.
        Message::create([
            'conversation_id' => $convo->id,
            'sender_id' => $bot->id,
            'type' => 'text',
            'body' => "سلام {$user->first_name} 👋\nمن دستیارِ مدیریت پروژه تدبیر هستم. هر منشن، یادآور وظیفه و درخواستِ امضای صورت‌جلسه از طریقِ این چت به اطلاعِ شما می‌رسد.",
        ]);

        return $convo;
    }

    /**
     * ارسالِ پیامِ خودکار از طرفِ بات به یک کاربر.
     */
    public function notify(User $user, string $body): Message
    {
        $bot = $this->getOrCreateBot();
        $convo = $this->conversationFor($user);

        return Message::create([
            'conversation_id' => $convo->id,
            'sender_id' => $bot->id,
            'type' => 'text',
            'body' => $body,
        ]);
    }
}
