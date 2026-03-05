<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «منشن» (از طریقِ دستیار تحویل می‌شود). */
class MentionResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'mentionable_type' => class_basename((string) $this->mentionable_type),
            'mentionable_id' => $this->mentionable_id,
            'seen_at' => $this->seen_at?->toIso8601String(),
            'mentioned_by' => UserSummaryResource::make($this->whenLoaded('mentionedBy')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
