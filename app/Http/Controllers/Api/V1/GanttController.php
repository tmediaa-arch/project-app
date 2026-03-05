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
 * @authenticated
 */
class GanttController extends ApiController
{
    /**
     * نمای گانتِ یک پروژه
     *
     * فازها، وظایف (با بازهٔ زمانی) و وابستگی‌های پروژه را برمی‌گرداند.
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     *
     * @response 200 {"success":true,"message":"نمای گانت.","data":{"phases":[{"id":1,"title":"فاز اول"}],"tasks":[{"id":1,"title":"وظیفه","starts_at":null,"due_at":null,"phase_id":1}],"dependencies":[{"predecessor_task_id":1,"dependent_task_id":2,"is_valid":true}]}}
     */
    public function show(Project $project): JsonResponse
    {
        $this->authorizeMember($project);

        $tasks = $project->tasks()->select('id', 'title', 'phase_id', 'starts_at', 'due_at', 'state', 'progress_percent')->get();
        $taskIds = $tasks->pluck('id');

        return $this->ok('نمای گانت.', [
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
        $this->authorizeMember($project);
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
     * افزودنِ وابستگیِ وظیفه
     *
     * یک پیکانِ پیش‌نیاز ← وابسته میان دو وظیفه ایجاد می‌کند.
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
        $this->authorizeMember($project);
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
        $this->authorizeMember($project);
        TaskDependency::where('id', $dependency)->delete();

        return $this->ok('وابستگی حذف شد.');
    }

    /** بررسیِ عضویتِ کاربرِ جاری در پروژه. */
    private function authorizeMember(Project $project): void
    {
        abort_unless(
            $project->members()->whereKey(auth('api')->id())->exists(),
            403,
            'به این پروژه دسترسی ندارید.',
        );
    }
}
