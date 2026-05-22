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

        $board = $project->board()->with([
            'columns.tasks' => fn ($q) => $q->withCount(['checklistItems', 'checklistItems as checklist_done' => fn ($r) => $r->where('is_done', true), 'reports as comments_count', 'attachments as attachments_count'])
                ->with('assignees', 'labels'),
        ])->firstOrFail();

        return $this->ok('بُردِ پروژه.', [
            'board_id' => $board->id,
            'progress_percent' => (float) $board->progress_percent,
            'columns' => $board->columns->map(fn (BoardColumn $column): array => [
                'id' => $column->id,
                'title' => $column->title,
                'preset_type' => $column->preset_type,
                'color' => $column->color,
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
            'color' => ['nullable', 'string', 'max:9'],
            'is_done_column' => ['nullable', 'boolean'],
        ]);

        $board = $project->board()->firstOrFail();
        $column = $board->columns()->create([
            'title' => $data['title'],
            'preset_type' => $data['preset_type'] ?? 'custom',
            'color' => $data['color'] ?? null,
            'is_done_column' => $data['is_done_column'] ?? false,
            'position' => $board->columns()->count(),
        ]);

        return $this->created('ستون افزوده شد.', [
            'id' => $column->id,
            'title' => $column->title,
            'color' => $column->color,
        ]);
    }

    /**
     * افزودنِ گروهی از ستون‌های پیش‌فرض (template) به بُرد.
     *
     * @bodyParam template string required یکی از: kanban|weekday|team_member|org_unit
     */
    public function storeColumnsFromTemplate(Request $request, Project $project): JsonResponse
    {
        $this->authorizeManager($project);
        $data = $request->validate([
            'template' => ['required', 'in:kanban,weekday,team_member,org_unit'],
        ]);

        $titles = $this->templateTitles($data['template'], $project);
        $colors = $this->templateColors($data['template']);
        $board = $project->board()->firstOrFail();
        $startPos = $board->columns()->count();
        $created = [];

        foreach ($titles as $i => $title) {
            $col = $board->columns()->create([
                'title' => $title,
                'preset_type' => $data['template'],
                'color' => $colors[$i % count($colors)],
                'position' => $startPos + $i,
                'is_done_column' => $data['template'] === 'kanban' && $title === 'انجام شده',
            ]);
            $created[] = ['id' => $col->id, 'title' => $col->title, 'color' => $col->color];
        }

        return $this->created('ستون‌ها از قالب افزوده شدند.', ['columns' => $created]);
    }

    /** پیش‌فرض‌های هر قالب. */
    private function templateTitles(string $template, Project $project): array
    {
        return match ($template) {
            'kanban' => ['برای انجام', 'در حال انجام', 'انجام شده', 'انجام نشده', 'لغو شده'],
            'org_unit' => ['واحد فروش', 'واحد مالی', 'واحد بازاریابی'],
            'weekday' => app()->getLocale() === 'fa'
                ? ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه']
                : ['Saturday', 'Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
            'team_member' => $project->members()
                ->select('users.id', 'users.first_name', 'users.last_name')
                ->get()
                ->map(fn ($u) => trim($u->first_name . ' ' . $u->last_name))
                ->filter()
                ->values()
                ->all(),
            default => [],
        };
    }

    /** رنگ‌های پیش‌فرض برای هر قالب. */
    private function templateColors(string $template): array
    {
        return match ($template) {
            'kanban' => ['#94a3b8', '#3b82f6', '#16a34a', '#dc2626', '#64748b'],
            'org_unit' => ['#7c3aed', '#16a34a', '#ea580c'],
            'weekday' => ['#3b82f6', '#06b6d4', '#16a34a', '#ea580c', '#dc2626', '#7c3aed', '#64748b'],
            'team_member' => ['#3b82f6', '#16a34a', '#dc2626', '#7c3aed', '#06b6d4', '#ea580c', '#db2777'],
            default => ['#94a3b8'],
        };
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
            'color' => ['sometimes', 'nullable', 'string', 'max:9'],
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

    /**
     * مرتب‌سازیِ گروهیِ ستون‌ها (آیتم #244).
     *
     * @bodyParam column_ids integer[] required ترتیبِ جدید
     */
    public function reorderColumns(Request $request, Project $project): JsonResponse
    {
        $this->authorizeManager($project);
        $data = $request->validate([
            'column_ids' => ['required', 'array', 'min:1'],
            'column_ids.*' => ['integer'],
        ]);

        foreach ($data['column_ids'] as $position => $id) {
            BoardColumn::where('id', $id)
                ->whereHas('board', fn ($q) => $q->where('project_id', $project->id))
                ->update(['position' => $position]);
        }

        return $this->ok('ترتیبِ ستون‌ها ذخیره شد.');
    }
}
