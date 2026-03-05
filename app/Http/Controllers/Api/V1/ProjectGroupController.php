<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\Project;
use App\Models\Tenant\ProjectGroupCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۲۲) گروه‌بندیِ پروژه‌ها
 *
 * سازماندهیِ پروژه‌ها در گروه‌های نام‌دار (یک پروژه می‌تواند در چند گروه باشد).
 *
 * @authenticated
 */
class ProjectGroupController extends ApiController
{
    /**
     * فهرستِ گروه‌های پروژه
     *
     * @response 200 {"success":true,"message":"گروه‌های پروژه.","data":[{"id":1,"title":"پروژه‌های بازاریابی","projects_count":3}]}
     */
    public function index(): JsonResponse
    {
        $groups = ProjectGroupCategory::withCount('projects')->orderBy('position')->get()
            ->map(fn (ProjectGroupCategory $group): array => [
                'id' => $group->id,
                'title' => $group->title,
                'color' => $group->color,
                'projects_count' => $group->projects_count,
            ]);

        return $this->ok('گروه‌های پروژه.', $groups);
    }

    /**
     * ساختِ گروهِ پروژه
     *
     * @bodyParam title string required عنوانِ گروه. Example: پروژه‌های بازاریابی
     * @bodyParam color string رنگِ HEX. Example: #f59e0b
     *
     * @response 201 {"success":true,"message":"گروه ساخته شد.","data":{"id":1,"title":"پروژه‌های بازاریابی"}}
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'color' => ['nullable', 'string', 'max:9'],
        ]);

        $group = ProjectGroupCategory::create([
            'title' => $data['title'],
            'color' => $data['color'] ?? null,
            'creator_id' => auth('api')->id(),
            'position' => ProjectGroupCategory::count(),
        ]);

        return $this->created('گروه ساخته شد.', ['id' => $group->id, 'title' => $group->title]);
    }

    /**
     * حذفِ گروهِ پروژه
     *
     * @urlParam project_group integer required شناسهٔ گروه. Example: 1
     *
     * @response 200 {"success":true,"message":"گروه حذف شد."}
     */
    public function destroy(ProjectGroupCategory $projectGroup): JsonResponse
    {
        $projectGroup->delete();

        return $this->ok('گروه حذف شد.');
    }

    /**
     * افزودنِ پروژه به گروه
     *
     * @urlParam project_group integer required شناسهٔ گروه. Example: 1
     * @bodyParam project_id integer required شناسهٔ پروژه. Example: 2
     *
     * @response 200 {"success":true,"message":"پروژه به گروه افزوده شد."}
     */
    public function attach(Request $request, ProjectGroupCategory $projectGroup): JsonResponse
    {
        $data = $request->validate(['project_id' => ['required', 'integer']]);
        Project::findOrFail($data['project_id']);

        $projectGroup->projects()->syncWithoutDetaching([$data['project_id']]);

        return $this->ok('پروژه به گروه افزوده شد.');
    }

    /**
     * برداشتنِ پروژه از گروه
     *
     * @urlParam project_group integer required شناسهٔ گروه. Example: 1
     * @urlParam project integer required شناسهٔ پروژه. Example: 2
     *
     * @response 200 {"success":true,"message":"پروژه از گروه برداشته شد."}
     */
    public function detach(ProjectGroupCategory $projectGroup, int $project): JsonResponse
    {
        $projectGroup->projects()->detach($project);

        return $this->ok('پروژه از گروه برداشته شد.');
    }
}
