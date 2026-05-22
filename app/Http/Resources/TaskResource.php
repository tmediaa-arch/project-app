<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «وظیفه». */
class TaskResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'project_id' => $this->project_id,
            'board_column_id' => $this->board_column_id,
            'phase_id' => $this->phase_id,
            'title' => $this->title,
            'description' => $this->description,
            'state' => $this->state,
            'progress_percent' => (int) $this->progress_percent,
            'weight' => $this->weight !== null ? (float) $this->weight : null,
            'reminder_at' => $this->reminder_at?->toIso8601String(),
            'due_at' => $this->due_at?->toIso8601String(),
            'starts_at' => $this->starts_at?->toIso8601String(),
            'completed_at' => $this->completed_at?->toIso8601String(),
            'is_template' => (bool) $this->is_template,
            'is_shared' => (bool) $this->is_shared,
            'board_position' => (int) $this->board_position,
            'creator' => UserSummaryResource::make($this->whenLoaded('creator')),
            'assignees' => UserSummaryResource::collection($this->whenLoaded('assignees')),
            'project' => ProjectResource::make($this->whenLoaded('project')),
            'labels' => $this->whenLoaded('labels', fn () => $this->labels->map(fn ($l) => [
                'id' => $l->id, 'name' => $l->name, 'color' => $l->color,
            ])->all()),
            'checklist_done' => $this->when(isset($this->checklist_done), fn () => (int) $this->checklist_done),
            'checklist_total' => $this->when(isset($this->checklist_items_count), fn () => (int) $this->checklist_items_count),
            'comments_count' => $this->when(isset($this->comments_count), fn () => (int) $this->comments_count),
            'attachments_count' => $this->when(isset($this->attachments_count), fn () => (int) $this->attachments_count),
            'cover_image_url' => $this->when($this->relationLoaded('attachments'), function () {
                $img = $this->attachments->first(fn ($a) => str_starts_with((string) $a->mime_type, 'image/'));
                if (! $img || ! $img->path) return null;
                try { return \Illuminate\Support\Facades\Storage::disk($img->disk)->url($img->path); }
                catch (\Throwable) { return null; }
            }),
            'recurrence' => $this->whenLoaded('recurrenceRule', fn (): ?array => $this->recurrenceRule ? [
                'frequency' => $this->recurrenceRule->frequency,
                'interval' => (int) $this->recurrenceRule->interval,
                'end_condition' => $this->recurrenceRule->end_condition,
                'end_count' => $this->recurrenceRule->end_count !== null ? (int) $this->recurrenceRule->end_count : null,
                'end_date' => $this->recurrenceRule->end_date?->toIso8601String(),
            ] : null),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
