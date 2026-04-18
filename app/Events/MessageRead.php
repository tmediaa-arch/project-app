<?php

declare(strict_types=1);

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * رویدادِ «خواندنِ پیام» — برای به‌روزرسانیِ بی‌درنگِ نشانگرِ «دیده شد».
 *
 * روی همان کانالِ خصوصیِ گفتگو پخش می‌شود و آخرین پیامِ خوانده‌شدهٔ یک
 * کاربر را اعلام می‌کند.
 */
class MessageRead implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(
        public int $conversationId,
        public int $userId,
        public int $lastReadMessageId,
    ) {}

    /** @return array<int, PrivateChannel> */
    public function broadcastOn(): array
    {
        return [new PrivateChannel(MessageSent::channelFor($this->conversationId))];
    }

    public function broadcastAs(): string
    {
        return 'message.read';
    }

    /** @return array<string, int> */
    public function broadcastWith(): array
    {
        return [
            'user_id' => $this->userId,
            'last_read_message_id' => $this->lastReadMessageId,
        ];
    }
}
