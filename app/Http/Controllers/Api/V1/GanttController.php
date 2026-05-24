<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\Project;
use App\Models\Tenant\Task;
use App\Models\Tenant\TaskDependency;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۱۵) گانت‌چارت
 *
 * نمای خط زمانیِ پروژه — فازها، نوارهای وظیفه و وابستگی‌ها.
 *
 * گانت به‌صورت پیش‌فرض فقط برای مدیرانِ پروژه (و مدیرانِ میزکار) است؛
 * اعضای دیگر تنها در صورتِ دریافتِ دسترسیِ فقط‌خواندنی آن را می‌بینند
 * (F-GANTT-6).
 *
 * @authenticated
 */
class GanttController extends ApiController
{
    /**
     * نمای گانتِ یک پروژه
     *
     * فازها، وظایف (با بازهٔ زمانی) و وابستگی‌های پروژه را برمی‌گرداند.
     * فیلدِ can_edit مشخص می‌کند که کاربرِ جاری اجازهٔ ویرایش دارد یا خیر.
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     *
     * @response 200 {"success":true,"message":"نمای گانت.","data":{"can_edit":true,"phases":[{"id":1,"title":"فاز اول"}],"tasks":[{"id":1,"title":"وظیفه","starts_at":null,"due_at":null,"phase_id":1}],"dependencies":[{"predecessor_task_id":1,"dependent_task_id":2,"is_valid":true}]}}
     * @response 403 {"success":false,"message":"به نمای گانتِ این پروژه دسترسی ندارید."}
     */
    public function show(Project $project): JsonResponse
    {
        $this->requireView($project);

        $tasks = $project->tasks()->select('id', 'title', 'phase_id', 'starts_at', 'due_at', 'state', 'progress_percent')->get();
        $taskIds = $tasks->pluck('id');

        return $this->ok('نمای گانت.', [
            'can_edit' => $this->canEdit($project),
            'phases' => $project->phases()->orderBy('position')->get(['id', 'title', 'color', 'position', 'starts_at', 'ends_at']),
            'tasks' => $tasks,
            'dependencies' => TaskDependency::whereIn('predecessor_task_id', $taskIds)
                ->orWhereIn('dependent_task_id', $taskIds)
                ->get(['id', 'predecessor_task_id', 'dependent_task_id', 'is_valid']),
        ]);
    }

    /**
     * افزودنِ فاز
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     * @bodyParam title string required عنوانِ فاز. Example: فاز طراحی
     * @bodyParam color string رنگِ HEX. Example: #22c55e
     *
     * @response 201 {"success":true,"message":"فاز افزوده شد.","data":{"id":1,"title":"فاز طراحی"}}
     */
    public function storePhase(Request $request, Project $project): JsonResponse
    {
        $this->requireEdit($project);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:9'],
        ]);

        $phase = $project->phases()->create([
            'title' => $data['title'],
            'color' => $data['color'] ?? null,
            'position' => $project->phases()->count(),
        ]);

        return $this->created('فاز افزوده شد.', ['id' => $phase->id, 'title' => $phase->title]);
    }

    /**
     * ترتیب‌دهیِ فازها — برای drag-reorder در سایدبارِ گانت.
     *
     * @bodyParam phase_ids integer[] required ترتیبِ جدیدِ شناسه‌ها. Example: [3,1,2]
     */
    public function reorderPhases(Request $request, Project $project): JsonResponse
    {
        $this->requireEdit($project);
        $data = $request->validate([
            'phase_ids' => ['required', 'array'],
            'phase_ids.*' => ['integer'],
        ]);

        foreach ($data['phase_ids'] as $position => $phaseId) {
            $project->phases()->whereKey($phaseId)->update(['position' => $position]);
        }

        return $this->ok('ترتیبِ فازها به‌روزرسانی شد.');
    }

    /**
     * حذفِ فاز — وظیفه‌هایِ متعلق به آن phase_id را null می‌کند.
     */
    public function destroyPhase(Project $project, int $phase): JsonResponse
    {
        $this->requireEdit($project);
        $row = $project->phases()->whereKey($phase)->first();
        abort_unless($row, 404, 'فاز یافت نشد.');

        $project->tasks()->where('phase_id', $row->id)->update(['phase_id' => null]);
        $row->delete();

        return $this->ok('فاز حذف شد.');
    }

    /**
     * زمان‌بندیِ مجددِ وظیفه
     *
     * بازهٔ زمانیِ یک وظیفه را تغییر می‌دهد (نتیجهٔ کشیدنِ نوار در گانت).
     * پس از تغییر، اعتبارِ وابستگی‌های پروژه بازمحاسبه می‌شود.
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     * @urlParam task integer required شناسهٔ وظیفه. Example: 5
     * @bodyParam starts_at string تاریخِ شروع. Example: 2026-06-01
     * @bodyParam due_at string تاریخِ سررسید. Example: 2026-06-10
     *
     * @response 200 {"success":true,"message":"بازهٔ زمانیِ وظیفه به‌روزرسانی شد."}
     */
    public function rescheduleTask(Request $request, Project $project, Task $task): JsonResponse
    {
        $this->requireEdit($project);
        abort_unless($task->project_id === $project->id, 404, 'وظیفه در این پروژه نیست.');

        $data = $request->validate([
            'starts_at' => ['sometimes', 'nullable', 'date'],
            'due_at' => ['sometimes', 'nullable', 'date'],
            'phase_id' => ['sometimes', 'nullable', 'integer'],
        ]);

        // اطمینان از اینکه فاز متعلق به همین پروژه است.
        if (array_key_exists('phase_id', $data) && $data['phase_id'] !== null) {
            $exists = $project->phases()->whereKey($data['phase_id'])->exists();
            abort_unless($exists, 422, 'فاز در این پروژه یافت نشد.');
        }

        $task->update($data);
        $this->recomputeDependencies($project);

        return $this->ok('وظیفه به‌روزرسانی شد.');
    }

    /**
     * افزودنِ وابستگیِ وظیفه
     *
     * یک پیکانِ پیش‌نیاز ← وابسته میان دو وظیفه ایجاد می‌کند. اعتبارِ
     * وابستگی (هم‌پوشان‌نبودنِ بازه‌ها) خودکار محاسبه می‌شود.
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     * @bodyParam predecessor_task_id integer required شناسهٔ وظیفهٔ پیش‌نیاز. Example: 1
     * @bodyParam dependent_task_id integer required شناسهٔ وظیفهٔ وابسته. Example: 2
     *
     * @response 201 {"success":true,"message":"وابستگی افزوده شد."}
     * @response 422 scenario="وظیفهٔ خارج از پروژه" {"success":false,"message":"هر دو وظیفه باید متعلق به همین پروژه باشند."}
     */
    public function storeDependency(Request $request, Project $project): JsonResponse
    {
        $this->requireEdit($project);
        $data = $request->validate([
            'predecessor_task_id' => ['required', 'integer'],
            'dependent_task_id' => ['required', 'integer', 'different:predecessor_task_id'],
        ]);

        $valid = Task::where('project_id', $project->id)
            ->whereIn('id', [$data['predecessor_task_id'], $data['dependent_task_id']])
            ->count() === 2;

        abort_unless($valid, 422, 'هر دو وظیفه باید متعلق به همین پروژه باشند.');

        TaskDependency::firstOrCreate([
            'predecessor_task_id' => $data['predecessor_task_id'],
            'dependent_task_id' => $data['dependent_task_id'],
        ], ['is_valid' => true]);

        $this->recomputeDependencies($project);

        return $this->created('وابستگی افزوده شد.');
    }

    /**
     * حذفِ وابستگیِ وظیفه
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     * @urlParam dependency integer required شناسهٔ وابستگی. Example: 1
     *
     * @response 200 {"success":true,"message":"وابستگی حذف شد."}
     */
    public function destroyDependency(Project $project, int $dependency): JsonResponse
    {
        $this->requireEdit($project);
        TaskDependency::where('id', $dependency)->delete();

        return $this->ok('وابستگی حذف شد.');
    }

    /** آیا کاربرِ جاری اجازهٔ ویرایشِ گانتِ این پروژه را دارد؟ */
    private function canEdit(Project $project): bool
    {
        $user = auth('api')->user();

        if (in_array($user->role, ['owner', 'admin'], true)) {
            return true;
        }

        return $project->members()
            ->whereKey($user->id)
            ->wherePivot('role', 'manager')
            ->exists();
    }

    /** آیا کاربرِ جاری اجازهٔ دیدنِ گانتِ این پروژه را دارد؟ */
    private function canView(Project $project): bool
    {
        if ($this->canEdit($project)) {
            return true;
        }

        return $project->members()
            ->whereKey(auth('api')->id())
            ->wherePivot('gantt_readonly', true)
            ->exists();
    }

    /** اطمینان از دسترسیِ دیدنِ گانت. */
    private function requireView(Project $project): void
    {
        abort_unless($this->canView($project), 403, 'به نمای گانتِ این پروژه دسترسی ندارید.');
    }

    /** اطمینان از دسترسیِ ویرایشِ گانت. */
    private function requireEdit(Project $project): void
    {
        abort_unless($this->canEdit($project), 403, 'برای ویرایشِ گانتِ این پروژه دسترسی ندارید.');
    }

    /**
     * بازمحاسبهٔ اعتبارِ وابستگی‌های پروژه.
     *
     * یک وابستگی معتبر است اگر بازهٔ پیش‌نیاز و وابسته هم‌پوشانی نداشته
     * باشند (سررسیدِ پیش‌نیاز ≤ شروعِ وابسته). در نبودِ تاریخ، معتبر فرض
     * می‌شود (F-GANTT-4).
     */
    private function recomputeDependencies(Project $project): void
    {
        $tasks = $project->tasks()->get(['id', 'starts_at', 'due_at'])->keyBy('id');
        if ($tasks->isEmpty()) {
            return;
        }

        $deps = TaskDependency::whereIn('predecessor_task_id', $tasks->keys())
            ->orWhereIn('dependent_task_id', $tasks->keys())
            ->get();

        foreach ($deps as $dep) {
            $pre = $tasks->get($dep->predecessor_task_id);
            $post = $tasks->get($dep->dependent_task_id);

            $valid = true;
            if ($pre?->due_at && $post?->starts_at) {
                $valid = $pre->due_at <= $post->starts_at;
            }

            if ((bool) $dep->is_valid !== $valid) {
                $dep->update(['is_valid' => $valid]);
            }
        }
    }
}
