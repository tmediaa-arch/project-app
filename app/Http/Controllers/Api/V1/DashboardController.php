<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\Task;
use Illuminate\Http\JsonResponse;

/**
 * @group ۴) داشبورد
 *
 * خلاصهٔ کارِ کاربر در یک نگاه.
 *
 * @authenticated
 */
class DashboardController extends ApiController
{
    /**
     * خلاصهٔ داشبورد
     *
     * شمارنده‌های کلیدیِ کاربرِ جاری: وظایفِ امروز، وظایفِ دارای تأخیر،
     * تعدادِ پروژه‌ها و اعلان‌های نخوانده.
     *
     * @response 200 {"success":true,"message":"خلاصهٔ داشبورد.","data":{"tasks_today":3,"tasks_overdue":1,"tasks_active":8,"projects_count":4,"unread_notifications":2}}
     */
    public function index(): JsonResponse
    {
        $user = auth('api')->user();

        $assignedTaskIds = $user->assignedTasks()->select('tasks.id')->pluck('tasks.id');

        $tasksToday = Task::whereIn('id', $assignedTaskIds)
            ->where('state', 'active')
            ->whereDate('due_at', today())
            ->count();

        $tasksOverdue = Task::whereIn('id', $assignedTaskIds)
            ->where('state', 'active')
            ->whereNotNull('due_at')
            ->where('due_at', '<', now()->subDay())
            ->count();

        $tasksActive = Task::whereIn('id', $assignedTaskIds)
            ->where('state', 'active')
            ->count();

        return $this->ok('خلاصهٔ داشبورد.', [
            'tasks_today' => $tasksToday,
            'tasks_overdue' => $tasksOverdue,
            'tasks_active' => $tasksActive,
            'projects_count' => $user->projects()->count(),
            'unread_notifications' => $user->unreadNotifications()->count(),
        ]);
    }
}
