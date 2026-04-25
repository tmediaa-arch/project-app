<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant\Project;
use Illuminate\Database\Eloquent\Collection;

/**
 * سرویسِ محاسبهٔ درصدِ پیشرفتِ پروژه.
 *
 * اگر هر دو سوییچِ «وظایف دارای وزن هستند» و «نمایش پیشرفت بر مبنای
 * وزن» در تنظیماتِ پیشرفتهٔ پروژه روشن باشد، الگوریتمِ پیشرفتِ وزنی
 * (§۳.۷ مدلِ دامنه) اعمال می‌شود؛ در غیر این صورت میانگینِ سادهٔ
 * درصدِ پیشرفتِ وظایف محاسبه می‌شود. نتیجه در ستونِ
 * projects.progress_percent کش می‌شود.
 */
class ProjectProgressService
{
    /** بازمحاسبه و ذخیرهٔ درصدِ پیشرفتِ یک پروژه. */
    public function recompute(Project $project): float
    {
        $tasks = $project->tasks()
            ->select(['progress_percent', 'weight'])
            ->get();

        $progress = $this->isWeighted($project)
            ? $this->weighted($tasks)
            : $this->simple($tasks);

        $progress = round($progress, 2);
        $project->update(['progress_percent' => $progress]);

        return $progress;
    }

    /** آیا پیشرفتِ وزنی برای این پروژه فعال است؟ */
    public function isWeighted(Project $project): bool
    {
        $settings = $project->advanced_settings ?? [];

        return (bool) ($settings['weighted_tasks_enabled'] ?? false)
            && (bool) ($settings['weighted_progress_enabled'] ?? false);
    }

    /**
     * الگوریتمِ پیشرفتِ وزنی (§۳.۷).
     *
     * @param  Collection<int, \App\Models\Tenant\Task>  $tasks
     */
    private function weighted(Collection $tasks): float
    {
        $totalWeight = 0.0;
        foreach ($tasks as $task) {
            $weight = max(0.0, (float) ($task->weight ?? 0));
            $totalWeight += $weight;
        }

        // وزنی فعال است ولی هیچ وظیفه‌ای وزن ندارد — فالبک به ساده.
        if ($totalWeight <= 0.0) {
            return $this->simple($tasks);
        }

        $sum = 0.0;
        foreach ($tasks as $task) {
            $weight = max(0.0, (float) ($task->weight ?? 0));
            if ($weight <= 0.0) {
                continue;
            }
            $percent = max(0, min(100, (int) $task->progress_percent));
            $sum += ($weight / $totalWeight) * $percent;
        }

        return $sum;
    }

    /**
     * میانگینِ سادهٔ درصدِ پیشرفتِ وظایف.
     *
     * @param  Collection<int, \App\Models\Tenant\Task>  $tasks
     */
    private function simple(Collection $tasks): float
    {
        $count = $tasks->count();
        if ($count === 0) {
            return 0.0;
        }

        $sum = 0.0;
        foreach ($tasks as $task) {
            $sum += max(0, min(100, (int) $task->progress_percent));
        }

        return $sum / $count;
    }
}
