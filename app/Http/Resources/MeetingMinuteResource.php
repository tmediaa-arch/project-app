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
            'reminder_interval_minutes' => $this->reminder_interval_minutes,
            'sms_invites_enabled' => (bool) $this->sms_invites_enabled,
            // صورتجلسهٔ پیشرفته پس از ارسال برای امضا قفلِ ویرایش می‌شود.
            'is_locked' => $this->type === 'advanced' && in_array($this->state, ['signing', 'operational'], true),
            'project_name' => $this->whenLoaded('project', fn () => $this->project?->title),
            'creator' => UserSummaryResource::make($this->whenLoaded('creator')),
            'agenda_items' => $this->whenLoaded('agendaItems', fn () => $this->agendaItems->map(fn ($i): array => [
                'id' => $i->id, 'text' => $i->text, 'position' => $i->position,
            ])),
            'resolutions' => $this->whenLoaded('resolutions', fn () => $this->resolutions->map(fn ($r): array => [
                'id' => $r->id, 'text' => $r->text, 'task_id' => $r->task_id, 'assigned_user_id' => $r->assigned_user_id,
            ])),
            'participants' => $this->whenLoaded('participants', fn () => $this->participants->map(fn ($p): array => [
                'id' => $p->id,
                'user_id' => $p->user_id,
                'name' => $p->user_id ? $p->user?->full_name : $p->external_name,
                'external_phone' => $p->external_phone,
                'role' => $p->role,
                'attendance_status' => $p->attendance_status,
                'attendance_note' => $p->attendance_note,
                'signed_at' => $p->signed_at?->toIso8601String(),
            ])),
            'reports' => $this->whenLoaded('reports', fn () => $this->reports->map(fn ($r): array => [
                'id' => $r->id,
                'body' => $r->body,
                'author' => $r->author?->full_name,
                'created_at' => $r->created_at?->toIso8601String(),
            ])),
            'signature_progress' => $this->whenLoaded('participants', function (): array {
                $total = $this->participants->count();
                $signed = $this->participants->whereNotNull('signed_at')->count();

                return [
                    'total' => $total,
                    'signed' => $signed,
                    'needed' => $total > 0 ? intdiv($total, 2) + 1 : 0,
                ];
            }),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
