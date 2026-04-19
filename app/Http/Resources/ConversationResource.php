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
            'my_role' => $this->whenLoaded('members', fn () => $this->members
                ->firstWhere('id', auth('api')->id())?->pivot->role),
            // نامِ کانالِ خصوصیِ WebSocket برای چتِ بی‌درنگ.
            'channel' => MessageSent::channelFor((int) $this->id),
            // نامِ کانالِ حضور برای نمایشِ کاربرانِ آنلاین.
            'presence_channel' => MessageSent::presenceChannelFor((int) $this->id),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
