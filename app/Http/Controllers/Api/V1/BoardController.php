<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\BoardColumn;
use App\Models\Tenant\Project;
use App\Http\Resources\TaskResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۲۱) بُردِ کانبان
 *
 * بُردِ پروژه و ستون‌های قابلِ سفارشیِ آن. هر ستون درصد پیشرفت را
 * کش می‌کند.
 *
 * @authenticated
 */
class BoardController extends ApiController
{
    /**
     * نمایشِ بُردِ پروژه
     *
     * ستون‌ها به‌همراهِ وظایفِ هر ستون.
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     *
     * @response 200 {"success":true,"message":"بُردِ پروژه.","data":{"board_id":1,"progress_percent":40,"columns":[{"id":1,"title":"انجام‌نشده","progress_percent":0,"tasks":[]}]}}
     */
    public function show(Project $project): JsonResponse
    {
        $this->authorizeMember($project);

        $board = $project->board()->with('columns.tasks.assignees')->firstOrFail();

        return $this->ok('بُردِ پروژه.', [
            'board_id' => $board->id,
            'progress_percent' => (float) $board->progress_percent,
            'columns' => $board->columns->map(fn (BoardColumn $column): array => [
                'id' => $column->id,
                'title' => $column->title,
                'preset_type' => $column->preset_type,
                'position' => $column->position,
                'progress_percent' => (float) $column->progress_percent,
                'is_done_column' => (bool) $column->is_done_column,
                'tasks' => TaskResource::collection($column->tasks),
            ]),
        ]);
    }

    /**
     * افزودنِ ستون به بُرد
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     * @bodyParam title string required عنوانِ ستون. Example: بازبینی
     * @bodyParam preset_type string نوعِ پیش‌فرض (kanban/org_unit/team_member/weekday/custom). Example: custom
     * @bodyParam is_done_column boolean آیا ستونِ «انجام‌شده» است؟ Example: false
     *
     * @response 201 {"success":true,"message":"ستون افزوده شد.","data":{"id":4,"title":"بازبینی"}}
     */
    public function storeColumn(Request $request, Project $project): JsonResponse
    {
        $this->authorizeManager($project);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'preset_type' => ['nullable', 'in:kanban,org_unit,team_member,weekday,custom'],
            'is_done_column' => ['nullable', 'boolean'],
        ]);

        $board = $project->board()->firstOrFail();
        $column = $board->columns()->create([
            'title' => $data['title'],
            'preset_type' => $data['preset_type'] ?? 'custom',
            'is_done_column' => $data['is_done_column'] ?? false,
            'position' => $board->columns()->count(),
        ]);

        return $this->created('ستون افزوده شد.', ['id' => $column->id, 'title' => $column->title]);
    }

    /**
     * ویرایشِ ستونِ بُرد
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     * @urlParam column integer required شناسهٔ ستون. Example: 4
     * @bodyParam title string عنوان. Example: بازبینیِ نهایی
     * @bodyParam position integer ترتیبِ ستون. Example: 2
     *
     * @response 200 {"success":true,"message":"ستون به‌روزرسانی شد."}
     */
    public function updateColumn(Request $request, Project $project, BoardColumn $column): JsonResponse
    {
        $this->authorizeManager($project);
        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'position' => ['sometimes', 'integer', 'min:0'],
            'is_done_column' => ['sometimes', 'boolean'],
        ]);

        $column->update($data);

        return $this->ok('ستون به‌روزرسانی شد.');
    }

    /**
     * حذفِ ستونِ بُرد
     *
     * ستون فقط در صورتِ خالی‌بودن (نداشتنِ وظیفه) قابلِ حذف است.
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     * @urlParam column integer required شناسهٔ ستون. Example: 4
     *
     * @response 200 {"success":true,"message":"ستون حذف شد."}
     * @response 422 scenario="ستونِ ناخالی" {"success":false,"message":"ستون باید خالی باشد تا حذف شود."}
     */
    public function destroyColumn(Project $project, BoardColumn $column): JsonResponse
    {
        $this->authorizeManager($project);

        if ($column->tasks()->exists()) {
            return $this->fail('ستون باید خالی باشد تا حذف شود.', 422);
        }

        $column->delete();

        return $this->ok('ستون حذف شد.');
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

    /** بررسیِ مدیر‌بودنِ کاربرِ جاری در پروژه. */
    private function authorizeManager(Project $project): void
    {
        abort_unless(
            $project->projectMembers()
                ->where('user_id', auth('api')->id())
                ->where('role', 'manager')
                ->exists(),
            403,
            'برای این اقدام باید مدیرِ پروژه باشید.',
        );
    }
}
