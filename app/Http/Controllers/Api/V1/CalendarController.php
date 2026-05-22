<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\MeetingMinute;
use App\Models\Tenant\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/**
 * @group ۱۶) تقویم
 *
 * گردآوریِ رویدادهای تقویم — وظایفِ پروژه‌های کاربر و صورتجلسه‌ها — در
 * یک بازهٔ زمانیِ مشخص. برای صفحهٔ تقویم (FullCalendar).
 *
 * @authenticated
 */
class CalendarController extends ApiController
{
    /**
     * فهرستِ رویدادهای تقویم در بازهٔ زمانیِ مشخص
     *
     * @queryParam start string شروعِ بازه (ISO 8601). Example: 2026-05-01T00:00:00Z
     * @queryParam end string پایانِ بازه (ISO 8601). Example: 2026-06-30T23:59:59Z
     *
     * @response 200 {"success":true,"message":"رویدادهای تقویم.","data":[{"id":"task-1","type":"task","title":"طراحی","start":"2026-05-10","end":"2026-05-15","color":"#2563eb"}]}
     */
    public function index(Request $request): JsonResponse
    {
        $data = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date'],
            'label_id' => ['nullable', 'integer'],
            'project_id' => ['nullable', 'integer'],
        ]);

        $start = isset($data['start']) ? Carbon::parse($data['start']) : Carbon::now()->subMonths(2);
        $end = isset($data['end']) ? Carbon::parse($data['end']) : Carbon::now()->addMonths(2);

        $user = auth('api')->user();
        $projectIds = $user->projects()->pluck('projects.id');

        $tasks = Task::query()
            ->whereIn('project_id', $projectIds)
            ->when($data['project_id'] ?? null, fn ($q, $p) => $q->where('project_id', $p))
            // فیلتر بر اساس برچسبِ وظیفه (آیتم #84)
            ->when($data['label_id'] ?? null, fn ($q, $l) =>
                $q->whereHas('labels', fn ($r) => $r->where('labels.id', $l)))
            ->where(function ($query) use ($start, $end): void {
                $query->whereBetween('starts_at', [$start, $end])
                    ->orWhereBetween('due_at', [$start, $end])
                    ->orWhere(function ($inner) use ($start, $end): void {
                        $inner->where('starts_at', '<=', $start)->where('due_at', '>=', $end);
                    });
            })
            ->with(['project:id,title,color'])
            ->limit(500)
            ->get();

        $meetings = MeetingMinute::query()
            ->whereIn('project_id', $projectIds)
            ->whereBetween('held_at', [$start, $end])
            ->limit(500)
            ->get();

        $events = [];

        foreach ($tasks as $task) {
            $startIso = $task->starts_at?->toIso8601String();
            $endIso = $task->due_at?->toIso8601String();
            if ($startIso === null && $endIso === null) {
                continue;
            }

            $events[] = [
                'id' => 'task-' . $task->id,
                'type' => 'task',
                'title' => $task->title,
                'start' => $startIso ?? $endIso,
                'end' => $endIso ?? $startIso,
                'allDay' => true,
                'color' => $task->project?->color ?? '#2563eb',
                'url' => $task->project_id !== null ? '/projects/' . $task->project_id : null,
                'extendedProps' => [
                    'project_id' => $task->project_id,
                    'project_title' => $task->project?->title,
                    'state' => $task->state,
                    'progress' => (int) $task->progress_percent,
                ],
            ];
        }

        foreach ($meetings as $meeting) {
            $heldIso = $meeting->held_at?->toIso8601String();
            if ($heldIso === null) {
                continue;
            }

            $events[] = [
                'id' => 'meeting-' . $meeting->id,
                'type' => 'meeting',
                'title' => $meeting->subject,
                'start' => $heldIso,
                'end' => $meeting->held_at->copy()->addHour()->toIso8601String(),
                'allDay' => false,
                'color' => '#7c3aed',
                'url' => '/meetings',
                'extendedProps' => [
                    'meeting_id' => $meeting->id,
                    'state' => $meeting->state,
                    'meeting_type' => $meeting->type,
                ],
            ];
        }

        return $this->ok('رویدادهای تقویم.', $events);
    }

    /**
     * فهرستِ روزهای تعطیلِ ایران (آیتم #83).
     * در حالِ حاضر تعطیلاتِ رسمیِ هفتگی (جمعه) + تعطیلاتِ ثابتِ شمسی.
     * می‌توان به API ملیّ تعطیلات وصل کرد.
     *
     * @queryParam start string شروع. @queryParam end string پایان.
     */
    public function holidays(Request $request): JsonResponse
    {
        $data = $request->validate([
            'start' => ['nullable', 'date'],
            'end' => ['nullable', 'date'],
        ]);
        $start = isset($data['start']) ? Carbon::parse($data['start']) : Carbon::now()->subMonth();
        $end = isset($data['end']) ? Carbon::parse($data['end']) : Carbon::now()->addMonth();

        // جمعه‌ها در بازه
        $holidays = [];
        $cursor = $start->copy();
        while ($cursor <= $end) {
            if ($cursor->isFriday()) {
                $holidays[] = [
                    'date' => $cursor->toDateString(),
                    'title' => 'جمعه — تعطیل',
                    'kind' => 'weekly',
                ];
            }
            $cursor->addDay();
        }

        // تعطیلاتِ ثابتِ شمسی (با تبدیلِ ساده Jalali → Gregorian via jdf library یا hard-coded)
        // برای ساده‌سازی، فعلاً فقط ۲ تعطیلِ ثابتِ گریگوری اضافه می‌کنیم
        $fixed = [
            ['m' => 3,  'd' => 21, 'title' => 'نوروز'],
            ['m' => 2,  'd' => 11, 'title' => 'پیروزی انقلاب اسلامی'],
        ];
        foreach ($fixed as $f) {
            $y = $start->year;
            $d = Carbon::create($y, $f['m'], $f['d']);
            if ($d->between($start, $end)) {
                $holidays[] = ['date' => $d->toDateString(), 'title' => $f['title'], 'kind' => 'fixed'];
            }
        }

        return $this->ok('تعطیلات.', $holidays);
    }
}
