<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\CustomerFile;
use App\Models\Tenant\Letter;
use App\Models\Tenant\MeetingMinute;
use App\Models\Tenant\Poll;
use App\Models\Tenant\Project;
use App\Models\Tenant\Task;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * @group ۲۲) خروجی PDF
 *
 * صدورِ گزارش‌های PDF (فارسی، RTL) برای وظایف، نامه‌ها، صورتجلسات، CRM،
 * گانت، نظرسنجی و مانیتورینگ. همهٔ خروجی‌ها از قالب‌های Blade مشترکِ
 * `resources/views/print/*.blade.php` ساخته می‌شوند.
 *
 * @authenticated
 */
class PrintController extends ApiController
{
    /** پرینتِ یک وظیفه با همهٔ گزارش‌ها. (آیتم‌های #21، #36، #170، #171) */
    public function task(Task $task): Response
    {
        $task->load(['project', 'assignees', 'creator', 'reports.author', 'checklistItems', 'customerFile']);
        $pdf = Pdf::loadView('print.task', ['task' => $task])->setPaper('a4');

        return $pdf->stream("task-{$task->id}.pdf");
    }

    /** پرینتِ کارهای انجام‌شدهٔ روزانه با فیلتر تاریخ و جمع وزن. (آیتم‌های #232، #258، #300) */
    public function dailyDone(Request $request): Response
    {
        $data = $request->validate([
            'date' => ['nullable', 'date'],
            'project_id' => ['nullable', 'integer'],
        ]);
        $day = isset($data['date']) ? \Carbon\Carbon::parse($data['date']) : now();
        $tasks = Task::query()
            ->whereHas('assignees', fn ($q) => $q->where('users.id', auth('api')->id()))
            ->where('state', 'completed')
            ->whereBetween('completed_at', [$day->copy()->startOfDay(), $day->copy()->endOfDay()])
            ->when($data['project_id'] ?? null, fn ($q, $p) => $q->where('project_id', $p))
            ->with(['project', 'customerFile'])
            ->get();

        $pdf = Pdf::loadView('print.daily-done', [
            'tasks' => $tasks,
            'date' => $day,
            'weight_sum' => $tasks->sum('weight'),
        ])->setPaper('a4');

        return $pdf->stream("daily-done-{$day->format('Y-m-d')}.pdf");
    }

    /** پرینتِ نامه. (آیتم #186) */
    public function letter(Letter $letter): Response
    {
        $letter->load(['author', 'recipients.user', 'paraphs.author', 'registry']);
        $pdf = Pdf::loadView('print.letter', ['letter' => $letter])->setPaper('a4');

        return $pdf->stream("letter-{$letter->id}.pdf");
    }

    /** پرینتِ صورتجلسه (ساده یا پیشرفته). (آیتم‌های #182، #185) */
    public function meeting(MeetingMinute $meeting): Response
    {
        $meeting->load(['agendaItems', 'resolutions', 'participants.user', 'reports.author', 'project']);
        $pdf = Pdf::loadView('print.meeting', ['meeting' => $meeting])->setPaper('a4');

        return $pdf->stream("meeting-{$meeting->id}.pdf");
    }

    /** پرینتِ پروندهٔ مشتری با نمایندگان. (آیتم‌های #41، #108، #338، #363) */
    public function customerFile(CustomerFile $customerFile): Response
    {
        $customerFile->load(['representatives', 'phoneNumbers', 'creator', 'members', 'labels']);
        $pdf = Pdf::loadView('print.customer-file', ['file' => $customerFile])->setPaper('a4');

        return $pdf->stream("customer-{$customerFile->id}.pdf");
    }

    /** پرینتِ مانیتورینگِ یک پروژه. (آیتم‌های #29، #38) */
    public function projectMonitoring(Project $project): Response
    {
        $project->loadCount(['projectMembers', 'tasks']);
        $project->load(['members']);
        $tasks = $project->tasks()->with('assignees')->get();
        $pdf = Pdf::loadView('print.project-monitoring', [
            'project' => $project,
            'tasks' => $tasks,
            'stats' => [
                'total' => $tasks->count(),
                'completed' => $tasks->where('state', 'completed')->count(),
                'late' => $tasks->whereNotNull('due_at')->filter(fn ($t) => $t->due_at < now() && $t->state !== 'completed')->count(),
            ],
        ])->setPaper('a4');

        return $pdf->stream("project-{$project->id}-monitoring.pdf");
    }

    /** پرینتِ نتایجِ نظرسنجی (آیتم #96). */
    public function poll(Poll $poll): Response
    {
        $poll->load(['questions.options', 'questions.options.votes.user']);
        $pdf = Pdf::loadView('print.poll', ['poll' => $poll])->setPaper('a4');

        return $pdf->stream("poll-{$poll->id}.pdf");
    }
}
