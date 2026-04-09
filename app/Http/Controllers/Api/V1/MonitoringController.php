<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\CustomerFile;
use App\Models\Tenant\Letter;
use App\Models\Tenant\Message;
use App\Models\Tenant\Note;
use App\Models\Tenant\Project;
use App\Models\Tenant\Task;
use App\Models\Tenant\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۱۸) مانیتورینگ تیم
 *
 * گزارش‌گیریِ مدیریتیِ فقط‌خواندنی. این ماژول مجوزدار است و دسترسیِ
 * پر‌اعتمادی محسوب می‌شود.
 *
 * @authenticated
 */
class MonitoringController extends ApiController
{
    /**
     * داشبوردِ کلیِ مانیتورینگ
     *
     * سنجه‌های ۳۰ روزهٔ سراسرِ میزکار.
     *
     * @response 200 {"success":true,"message":"داشبوردِ مانیتورینگ.","data":{"messages_30d":1200,"letters_30d":40,"tasks_created_30d":85,"tasks_completed_30d":60,"customer_files":15,"notes":30}}
     */
    public function overview(): JsonResponse
    {
        $this->authorizeMonitoring();
        $since = now()->subDays(30);

        return $this->ok('داشبوردِ مانیتورینگ.', [
            'messages_30d' => Message::where('created_at', '>=', $since)->count(),
            'letters_30d' => Letter::where('created_at', '>=', $since)->count(),
            'tasks_created_30d' => Task::where('created_at', '>=', $since)->count(),
            'tasks_completed_30d' => Task::where('state', 'completed')->where('completed_at', '>=', $since)->count(),
            'customer_files' => CustomerFile::count(),
            'notes' => Note::count(),
            'active_projects' => Project::where('status', 'active')->count(),
        ]);
    }

    /**
     * مانیتورینگِ اعضا
     *
     * فعالیتِ هر عضو: وظایفِ تخصیص‌یافته و تکمیل‌شده و حضورِ آنلاین.
     *
     * @response 200 {"success":true,"message":"مانیتورینگِ اعضا.","data":[{"id":1,"full_name":"علی رضایی","tasks_assigned":12,"tasks_completed":7,"presence_status":"online"}]}
     */
    public function members(): JsonResponse
    {
        $this->authorizeMonitoring();

        $members = User::where('status', 'active')->get()->map(fn (User $user): array => [
            'id' => $user->id,
            'full_name' => trim($user->first_name . ' ' . $user->last_name),
            'tasks_assigned' => $user->assignedTasks()->count(),
            'tasks_completed' => $user->assignedTasks()->where('state', 'completed')->count(),
            'presence_status' => $user->presence_status,
            'last_seen_at' => $user->last_seen_at?->toIso8601String(),
        ]);

        return $this->ok('مانیتورینگِ اعضا.', $members);
    }

    /**
     * مانیتورینگِ پروژه‌ها
     *
     * وضعیتِ کلیِ همهٔ پروژه‌ها به‌همراه درصد پیشرفت.
     *
     * @response 200 {"success":true,"message":"مانیتورینگِ پروژه‌ها.","data":[{"id":1,"title":"پروژهٔ نمونه","status":"active","progress_percent":40,"tasks_count":24}]}
     */
    public function projects(): JsonResponse
    {
        $this->authorizeMonitoring();

        $projects = Project::withCount('tasks')->get()->map(fn (Project $project): array => [
            'id' => $project->id,
            'title' => $project->title,
            'status' => $project->status,
            'progress_percent' => (float) $project->progress_percent,
            'tasks_count' => $project->tasks_count,
        ]);

        return $this->ok('مانیتورینگِ پروژه‌ها.', $projects);
    }

    /**
     * مانیتورینگِ وظایف
     *
     * فهرستِ سراسریِ فقط‌مدیرانه از همهٔ وظایفِ میزکار (F-MON-5).
     *
     * @queryParam state string فیلتر بر اساس وضعیت. Example: completed
     * @queryParam project_id integer فیلتر بر اساس پروژه. Example: 1
     *
     * @response 200 {"success":true,"message":"مانیتورینگِ وظایف.","data":[{"id":1,"title":"طراحی","state":"active"}],"meta":{"current_page":1,"last_page":1,"per_page":50,"total":1}}
     */
    public function tasks(Request $request): JsonResponse
    {
        $this->authorizeMonitoring();

        $tasks = Task::query()
            ->when($request->filled('state'), fn ($q) => $q->where('state', $request->string('state')))
            ->when($request->filled('project_id'), fn ($q) => $q->where('project_id', $request->integer('project_id')))
            ->with(['creator', 'assignees', 'project'])
            ->latest()
            ->paginate(50);

        $data = $tasks->getCollection()->map(fn (Task $task): array => [
            'id' => $task->id,
            'title' => $task->title,
            'state' => $task->state,
            'progress_percent' => (int) $task->progress_percent,
            'due_at' => $task->due_at?->toIso8601String(),
            'project' => $task->project ? ['id' => $task->project->id, 'title' => $task->project->title] : null,
            'creator' => $task->creator ? trim($task->creator->first_name . ' ' . $task->creator->last_name) : null,
            'assignees' => $task->assignees->map(fn ($a): string => trim($a->first_name . ' ' . $a->last_name))->values(),
        ]);

        return $this->paginated('مانیتورینگِ وظایف.', $tasks, $data);
    }

    /** بررسیِ مجوزِ دسترسی به مانیتورینگ. */
    private function authorizeMonitoring(): void
    {
        $user = auth('api')->user();
        $allowed = in_array($user->role, ['owner', 'admin'], true) || $user->hasPermission('monitoring');

        abort_unless($allowed, 403, 'برای دسترسی به مانیتورینگ مجوز ندارید.');
    }
}
