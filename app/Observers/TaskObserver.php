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
