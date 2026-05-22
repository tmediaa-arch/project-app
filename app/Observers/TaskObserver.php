<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Tenant\Project;
use App\Models\Tenant\Task;
use App\Services\ProjectProgressService;

/**
 * تماشاچیِ مدلِ Task — با هر تغییرِ مؤثر، درصدِ پیشرفتِ پروژهٔ مرتبط
 * (و در صورتِ جابه‌جایی، پروژهٔ قبلی) را بازمحاسبه می‌کند.
 */
class TaskObserver
{
    public function __construct(private readonly ProjectProgressService $progress) {}

    public function saved(Task $task): void
    {
        if ($task->wasChanged('project_id')) {
            $previousId = $task->getOriginal('project_id');
            if ($previousId !== null) {
                $previous = Project::find($previousId);
                if ($previous !== null) {
                    $this->progress->recompute($previous);
                }
            }
        }

        if ($task->project_id !== null) {
            $project = $task->project ?? Project::find($task->project_id);
            if ($project !== null) {
                $this->progress->recompute($project);
            }
        }

        // اطلاع به ایجاد کنندهٔ وظیفه از تغییرات (آیتم #305).
        // فقط زمانی که فیلدِ مهمی (state, due_at, progress_percent) عوض شده باشد.
        if ($task->wasChanged(['state', 'due_at', 'progress_percent', 'completed_at'])
            && $task->creator_id
            && $task->creator_id !== auth('api')->id()) {
            try {
                \DB::table('notifications')->insert([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'type' => 'App\\Notifications\\TaskChanged',
                    'notifiable_type' => \App\Models\Tenant\User::class,
                    'notifiable_id' => $task->creator_id,
                    'data' => json_encode([
                        'task_id' => $task->id,
                        'title' => $task->title,
                        'changes' => $task->getChanges(),
                        'changed_by' => auth('api')->id(),
                    ], JSON_UNESCAPED_UNICODE),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } catch (\Throwable) { /* ignore */ }
        }

        // اطلاع به انجام‌دهندگانِ وظایفِ وابسته وقتی پیش‌نیاز تکمیل شد (آیتم #13).
        if ($task->wasChanged('state') && $task->state === 'completed') {
            try {
                $dependents = \App\Models\Tenant\TaskDependency::where('depends_on_task_id', $task->id)
                    ->with('task.assignees')
                    ->get();
                foreach ($dependents as $dep) {
                    foreach (($dep->task?->assignees ?? []) as $assignee) {
                        \DB::table('notifications')->insert([
                            'id' => (string) \Illuminate\Support\Str::uuid(),
                            'type' => 'App\\Notifications\\PrerequisiteCompleted',
                            'notifiable_type' => \App\Models\Tenant\User::class,
                            'notifiable_id' => $assignee->id,
                            'data' => json_encode([
                                'prerequisite_task_id' => $task->id,
                                'prerequisite_title' => $task->title,
                                'dependent_task_id' => $dep->task->id,
                                'dependent_title' => $dep->task->title,
                            ], JSON_UNESCAPED_UNICODE),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                }
            } catch (\Throwable) { /* ignore — جدول task_dependencies ممکن است نباشد */ }
        }
    }

    public function deleted(Task $task): void
    {
        $this->recomputeIfPossible($task);
    }

    public function restored(Task $task): void
    {
        $this->recomputeIfPossible($task);
    }

    public function forceDeleted(Task $task): void
    {
        $this->recomputeIfPossible($task);
    }

    private function recomputeIfPossible(Task $task): void
    {
        if ($task->project_id === null) {
            return;
        }

        $project = Project::find($task->project_id);
        if ($project !== null) {
            $this->progress->recompute($project);
        }
    }
}
