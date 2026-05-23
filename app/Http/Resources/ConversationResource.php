<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «گفتگو». */
class ConversationResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $authId = auth('api')->id();
        $myMember = $this->whenLoaded('members', fn () => $this->members->firstWhere('id', $authId));
        $latest = $this->relationLoaded('latestMessage') ? $this->latestMessage : null;

        return [
            'id' => $this->id,
            'type' => $this->type,
            'title' => $this->title,
            'icon_path' => $this->icon_path,
            'project_id' => $this->project_id,
            'customer_file_id' => $this->customer_file_id,
            'members_count' => $this->whenCounted('conversationMembers'),
            'members' => UserSummaryResource::collection($this->whenLoaded('members')),
            // آخرین پیامِ خوانده‌شدهٔ هر عضو — برای نشانگرِ «دیده شد».
            'member_reads' => $this->whenLoaded('members', fn () => $this->members->map(fn ($member) => [
                'user_id' => $member->id,
                'last_read_message_id' => $member->pivot->last_read_message_id,
            ])->values()),
            'pinned_message' => MessageResource::make($this->whenLoaded('pinnedMessage')),
            // نقشِ کاربرِ جاری در گفتگو (member/admin) — برای محدودیتِ کانال.
            'my_role' => $this->whenLoaded('members', fn () => $myMember?->pivot->role),
            // پیش‌نمایشِ آخرین پیام و زمانش برای کارتِ فهرستِ گفتگوها.
            'last_message' => $latest ? [
                'id' => $latest->id,
                'type' => $latest->type,
                'body' => $latest->body,
                'sender_name' => $latest->sender?->full_name,
                'created_at' => $latest->created_at?->toIso8601String(),
            ] : null,
            // شمارهٔ پیامِ نخوانده برای کاربرِ جاری.
            'unread_count' => $this->when(isset($this->unread_count), fn () => (int) $this->unread_count),
            // وضعیتِ اعلانِ کاربر در این گفتگو (mute).
            'notifications_enabled' => $this->whenLoaded('members', fn () => (bool) ($myMember?->pivot->notifications_enabled ?? true)),
            // نامِ کانالِ خصوصیِ WebSocket برای چتِ بی‌درنگ.
            'channel' => MessageSent::channelFor((int) $this->id),
            // نامِ کانالِ حضور برای نمایشِ کاربرانِ آنلاین.
            'presence_channel' => MessageSent::presenceChannelFor((int) $this->id),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
