<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «نامه». */
class LetterResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'subject' => $this->subject,
            'body' => $this->body,
            'kind' => $this->kind,
            'parent_letter_id' => $this->parent_letter_id,
            'is_archived' => (bool) $this->is_archived,
            'archived_at' => $this->archived_at?->toIso8601String(),
            'author' => UserSummaryResource::make($this->whenLoaded('author')),
            'recipients' => $this->whenLoaded('letterRecipients', fn () => $this->letterRecipients->map(fn ($r): array => [
                'user' => UserSummaryResource::make($r->user),
                'kind' => $r->kind,
                'read_at' => $r->read_at?->toIso8601String(),
            ])),
            'recipients_count' => $this->whenCounted('letterRecipients'),
            'is_unread' => $this->whenCounted('is_unread', fn () => (bool) $this->is_unread),
            'paraphs' => $this->whenLoaded('paraphs', fn () => $this->paraphs->map(fn ($p): array => [
                'id' => $p->id,
                'kind' => $p->kind,
                'body' => $p->body,
                'target_excerpt' => $p->target_excerpt,
                'author' => UserSummaryResource::make($p->author),
                'created_at' => $p->created_at?->toIso8601String(),
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
