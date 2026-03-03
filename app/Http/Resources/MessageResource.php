<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «پیام». */
class MessageResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'conversation_id' => $this->conversation_id,
            'type' => $this->type,
            'body' => $this->body,
            'reply_to_id' => $this->reply_to_id,
            'forwarded_from_id' => $this->forwarded_from_id,
            'edited_at' => $this->edited_at?->toIso8601String(),
            'sender' => UserSummaryResource::make($this->whenLoaded('sender')),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
