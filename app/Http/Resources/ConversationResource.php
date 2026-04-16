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
            // نامِ کانالِ خصوصیِ WebSocket برای چتِ بی‌درنگ.
            'channel' => MessageSent::channelFor((int) $this->id),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
