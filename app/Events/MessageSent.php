<?php

declare(strict_types=1);

namespace App\Events;

use App\Http\Resources\MessageResource;
use App\Models\Tenant\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * رویدادِ «پیامِ تازه» — برای چتِ بی‌درنگ روی WebSocket پخش می‌شود.
 *
 * نامِ کانال با کلیدِ مستأجر فضای‌نام‌بندی می‌شود تا گفتگوهایِ مستأجرانِ
 * مختلف روی یک سرورِ Reverbِ مشترک با هم تداخل نکنند.
 */
class MessageSent implements ShouldBroadcast
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(public Message $message) {}

    /** نامِ کاملِ کانالِ خصوصیِ یک گفتگو (منبعِ یکتای حقیقت). */
    public static function channelFor(int $conversationId): string
    {
        return 'tenant.' . (tenant()?->getTenantKey() ?? 'central') . ".conversation.{$conversationId}";
    }

    /** نامِ کانالِ حضورِ یک گفتگو — برای نمایشِ کاربرانِ آنلاین. */
    public static function presenceChannelFor(int $conversationId): string
    {
        return 'tenant.' . (tenant()?->getTenantKey() ?? 'central') . ".presence.conversation.{$conversationId}";
    }

    /** @return array<int, PrivateChannel> */
    public function broadcastOn(): array
    {
        return [new PrivateChannel(self::channelFor((int) $this->message->conversation_id))];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    /** @return array<string, mixed> */
    public function broadcastWith(): array
    {
        return [
            'message' => MessageResource::make($this->message->loadMissing('sender', 'attachments'))->resolve(),
        ];
    }
}
