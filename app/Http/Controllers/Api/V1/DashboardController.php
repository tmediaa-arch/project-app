<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\Letter;
use App\Models\Tenant\Task;
use App\Models\Tenant\User;
use Illuminate\Http\JsonResponse;

/**
 * @group ۴) داشبورد
 *
 * خلاصهٔ کارِ کاربر در یک نگاه — صفحهٔ فرودِ شخصی.
 *
 * @authenticated
 */
class DashboardController extends ApiController
{
    /**
     * خلاصهٔ داشبورد
     *
     * دادهٔ کاملِ صفحهٔ داشبورد طبقِ §۲.۵ نیازمندی‌های عملکردی:
     * شمارنده‌ها، وظایفِ امروز، وظایفِ دارای تأخیر (مرتب بر اساسِ
     * بیشترین تأخیر)، نمای کلیِ پروژه‌ها، نوارِ همکاران و آخرین نامه‌ها.
     *
     * @response 200 scenario="نمونه" {"success":true,"message":"خلاصهٔ داشبورد.","data":{"summary":{"tasks_today":3,"tasks_overdue":1,"tasks_active":8,"projects_count":4,"unread_notifications":2}}}
     */
    public function index(): JsonResponse
    {
        $user = auth('api')->user();
        $assignedTaskIds = $user->assignedTasks()->select('tasks.id')->pluck('tasks.id');

        // F-DASH-1 — وظایفِ امروز و دارای تأخیر.
        $today = Task::whereIn('id', $assignedTaskIds)
            ->where('state', 'active')
            ->whereDate('due_at', today())
            ->with('project:id,title,color')
            ->orderBy('due_at')
            ->get();

        // F-DASH-2 — مرتب بر اساسِ بیشترین تأخیر (قدیمی‌ترین سررسید نخست).
        $overdue = Task::whereIn('id', $assignedTaskIds)
            ->where('state', 'active')
            ->whereNotNull('due_at')
            ->where('due_at', '<', now()->subDay())
            ->with('project:id,title,color')
            ->orderBy('due_at')
            ->get();

        $activeCount = Task::whereIn('id', $assignedTaskIds)
            ->where('state', 'active')
            ->count();

        $mapTask = static fn (Task $task): array => [
            'id' => $task->id,
            'title' => $task->title,
            'state' => $task->state,
            'due_at' => $task->due_at?->toIso8601String(),
            'progress_percent' => (int) $task->progress_percent,
            'project' => $task->project === null ? null : [
                'id' => $task->project->id,
                'title' => $task->project->title,
                'color' => $task->project->color,
            ],
        ];

        // F-DASH-2 — نمای کلیِ پروژه‌های کاربر.
        $projects = $user->projects()->get()->map(static fn ($project): array => [
            'id' => $project->id,
            'title' => $project->title,
            'color' => $project->color,
            'status' => $project->status,
            'type' => $project->type,
            'progress_percent' => (float) $project->progress_percent,
        ])->values();

        // F-DASH-3 — نوارِ همکاران: آخرین وظیفهٔ تکمیل‌شدهٔ هر همکار.
        $colleagues = User::where('id', '!=', $user->id)
            ->where('status', 'active')
            ->orderBy('first_name')
            ->limit(12)
            ->get()
            ->map(static function (User $colleague): array {
                $lastTask = Task::where('state', 'completed')
                    ->whereNotNull('completed_at')
                    ->whereHas('assignees', static fn ($q) => $q->where('users.id', $colleague->id))
                    ->orderByDesc('completed_at')
                    ->first(['id', 'title', 'completed_at']);

                return [
                    'id' => $colleague->id,
                    'full_name' => trim($colleague->first_name.' '.$colleague->last_name),
                    'avatar_path' => $colleague->avatar_path,
                    'presence_status' => $colleague->presence_status,
                    'last_completed_task' => $lastTask?->title,
                    'last_completed_at' => $lastTask?->completed_at?->toIso8601String(),
                ];
            })->values();

        // F-DASH-1 — آخرین نامه‌ها (نوشته‌شده یا دریافت‌شده).
        $letters = Letter::where('author_id', $user->id)
            ->orWhereHas('recipients', static fn ($q) => $q->where('users.id', $user->id))
            ->with('author:id,first_name,last_name')
            ->latest()
            ->limit(6)
            ->get()
            ->map(static fn (Letter $letter): array => [
                'id' => $letter->id,
                'subject' => $letter->subject,
                'kind' => $letter->kind,
                'author' => $letter->author === null
                    ? null
                    : trim($letter->author->first_name.' '.$letter->author->last_name),
                'created_at' => $letter->created_at?->toIso8601String(),
            ])->values();

        // F-DASH-5 — نشان‌شده‌ها: وظیفه/نامه/پیامِ نشان‌خورده.
        $bookmarks = $user->bookmarks()
            ->with('bookmarkable')
            ->latest()
            ->limit(6)
            ->get()
            ->map(static function ($bookmark): array {
                $item = $bookmark->bookmarkable;
                $label = $item?->title
                    ?? $item?->subject
                    ?? (isset($item->body) ? mb_substr((string) $item->body, 0, 60) : '—');

                return [
                    'id' => $bookmark->id,
                    'type' => class_basename((string) $bookmark->bookmarkable_type),
                    'label' => $label,
                    'created_at' => $bookmark->created_at?->toIso8601String(),
                ];
            })->values();

        // KPIهای مدیریتی — فقط برای مدیرانِ میزکار (آیتم‌های #72، #73، #138)
        $isManager = in_array($user->role, ['owner', 'admin'], true);
        $managerStats = null;
        if ($isManager) {
            $mostOverdue = \App\Models\Tenant\Task::query()
                ->whereIn('state', ['active', 'paused', 'awaiting_approval'])
                ->whereNotNull('due_at')
                ->where('due_at', '<', now())
                ->orderBy('due_at')
                ->with(['project:id,title', 'assignees:id,first_name,last_name'])
                ->first();

            $topUser = \App\Models\Tenant\User::query()
                ->where('status', 'active')
                ->where(fn ($q) => $q->whereNull('is_bot')->orWhere('is_bot', false))
                ->withCount(['assignedTasks as open_tasks_count' => fn ($q) =>
                    $q->whereIn('state', ['active', 'paused', 'awaiting_approval'])])
                ->orderByDesc('open_tasks_count')
                ->first();

            $directMessages30d = \App\Models\Tenant\Message::query()
                ->whereHas('conversation', fn ($q) => $q->where('type', 'direct'))
                ->where('created_at', '>=', now()->subDays(30))
                ->count();

            $managerStats = [
                'most_overdue_task' => $mostOverdue ? [
                    'id' => $mostOverdue->id,
                    'title' => $mostOverdue->title,
                    'project_title' => $mostOverdue->project?->title,
                    'days_overdue' => (int) abs($mostOverdue->due_at->diffInDays(now())),
                    'assignee' => optional($mostOverdue->assignees->first(), fn ($a) => trim($a->first_name . ' ' . $a->last_name)),
                ] : null,
                'top_user' => $topUser ? [
                    'id' => $topUser->id,
                    'full_name' => trim($topUser->first_name . ' ' . $topUser->last_name),
                    'open_tasks_count' => (int) $topUser->open_tasks_count,
                ] : null,
                'direct_messages_30d' => $directMessages30d,
            ];
        }

        return $this->ok('خلاصهٔ داشبورد.', [
            'summary' => [
                'tasks_today' => $today->count(),
                'tasks_overdue' => $overdue->count(),
                'tasks_active' => $activeCount,
                'projects_count' => $projects->count(),
                'unread_notifications' => $user->unreadNotifications()->count(),
            ],
            'tasks_today' => $today->map($mapTask)->values(),
            'tasks_overdue' => $overdue->map($mapTask)->values(),
            'projects' => $projects,
            'colleagues' => $colleagues,
            'recent_letters' => $letters,
            'bookmarks' => $bookmarks,
            'manager_stats' => $managerStats,
        ]);
    }

    /**
     * شمارنده‌های ناوبری — برای نمایش badge کنارِ آیتم‌های منو.
     *
     * @response 200 {"success":true,"message":"","data":{"tasks_active":3,"tasks_done_today":1,"letters_unread":2,"meetings_upcoming":1}}
     */
    public function navCounts(): JsonResponse
    {
        $user = auth('api')->user();
        $todayStart = now()->startOfDay();

        $tasksActive = \App\Models\Tenant\Task::query()
            ->whereHas('assignees', fn ($q) => $q->where('users.id', $user->id))
            ->whereIn('state', ['active', 'paused', 'awaiting_approval'])
            ->count();

        $tasksDoneToday = \App\Models\Tenant\Task::query()
            ->whereHas('assignees', fn ($q) => $q->where('users.id', $user->id))
            ->where('state', 'completed')
            ->where('completed_at', '>=', $todayStart)
            ->count();

        $lettersUnread = 0;
        if (class_exists(\App\Models\Tenant\Letter::class)) {
            $lettersUnread = \DB::table('letter_recipients')
                ->where('user_id', $user->id)
                ->whereNull('read_at')
                ->count();
        }

        $meetingsUpcoming = 0;
        if (class_exists(\App\Models\Tenant\MeetingMinute::class)) {
            $meetingsUpcoming = \App\Models\Tenant\MeetingMinute::query()
                ->whereIn('state', ['draft', 'signing'])
                ->whereNotNull('held_at')
                ->where('held_at', '>=', now())
                ->where('held_at', '<=', now()->addDays(7))
                ->count();
        }

        // شمارهٔ کلِ پیام‌های نخوانده در تمامِ گفتگوهای کاربر — برای badge آیتمِ «چت».
        $chatUnread = 0;
        if (class_exists(\App\Models\Tenant\Message::class)) {
            $chatUnread = (int) \DB::table('messages as m')
                ->join('conversation_members as cm', function ($j) use ($user): void {
                    $j->on('cm.conversation_id', '=', 'm.conversation_id')
                        ->where('cm.user_id', $user->id);
                })
                ->where('m.sender_id', '!=', $user->id)
                ->whereRaw('m.id > COALESCE(cm.last_read_message_id, 0)')
                ->count();
        }

        return $this->ok('', [
            'tasks_active' => $tasksActive,
            'tasks_done_today' => $tasksDoneToday,
            'letters_unread' => $lettersUnread,
            'meetings_upcoming' => $meetingsUpcoming,
            'chat_unread' => $chatUnread,
        ]);
    }
}
