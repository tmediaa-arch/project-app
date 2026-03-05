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

    /** بررسیِ مجوزِ دسترسی به مانیتورینگ. */
    private function authorizeMonitoring(): void
    {
        $user = auth('api')->user();
        $allowed = in_array($user->role, ['owner', 'admin'], true) || $user->hasPermission('monitoring');

        abort_unless($allowed, 403, 'برای دسترسی به مانیتورینگ مجوز ندارید.');
    }
}
