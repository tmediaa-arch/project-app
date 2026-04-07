<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «صورتجلسه». */
class MeetingMinuteResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'state' => $this->state,
            'subject' => $this->subject,
            'location' => $this->location,
            'body' => $this->body,
            'held_at' => $this->held_at?->toIso8601String(),
            'project_id' => $this->project_id,
            'customer_file_id' => $this->customer_file_id,
            'is_template' => (bool) $this->is_template,
            'project_name' => $this->whenLoaded('project', fn () => $this->project?->title),
            'creator' => UserSummaryResource::make($this->whenLoaded('creator')),
            'agenda_items' => $this->whenLoaded('agendaItems', fn () => $this->agendaItems->map(fn ($i): array => [
                'id' => $i->id, 'text' => $i->text, 'position' => $i->position,
            ])),
            'resolutions' => $this->whenLoaded('resolutions', fn () => $this->resolutions->map(fn ($r): array => [
                'id' => $r->id, 'text' => $r->text, 'task_id' => $r->task_id, 'assigned_user_id' => $r->assigned_user_id,
            ])),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
