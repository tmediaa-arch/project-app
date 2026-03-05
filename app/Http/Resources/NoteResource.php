<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «یادداشت». */
class NoteResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
            'color' => $this->color,
            'state' => $this->state,
            'image_path' => $this->image_path,
            'checklist_items' => $this->whenLoaded('checklistItems', fn () => $this->checklistItems->map(fn ($item): array => [
                'id' => $item->id,
                'text' => $item->text,
                'is_done' => (bool) $item->is_done,
                'position' => $item->position,
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
