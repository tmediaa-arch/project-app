<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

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
            'reply_to' => $this->whenLoaded('replyTo', function (): ?array {
                if (! $this->replyTo) {
                    return null;
                }

                return [
                    'id' => $this->replyTo->id,
                    'body' => $this->replyTo->body,
                    'type' => $this->replyTo->type,
                    'sender_name' => $this->replyTo->sender
                        ? trim(($this->replyTo->sender->first_name ?? '') . ' ' . ($this->replyTo->sender->last_name ?? ''))
                        : null,
                ];
            }),
            'forwarded_from_id' => $this->forwarded_from_id,
            'edited_at' => $this->edited_at?->toIso8601String(),
            'sender' => UserSummaryResource::make($this->whenLoaded('sender')),
            'attachment' => $this->whenLoaded('attachments', function (): ?array {
                $file = $this->attachments->first();

                return $file ? [
                    'url' => Storage::disk($file->disk)->url($file->path),
                    'mime_type' => $file->mime_type,
                    'size_bytes' => (int) $file->size_bytes,
                ] : null;
            }),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
