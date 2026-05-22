<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\CustomerFile;
use App\Models\Tenant\Letter;
use App\Models\Tenant\MeetingMinute;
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

        $members = User::where('status', 'active')
            ->where(fn ($q) => $q->whereNull('is_bot')->orWhere('is_bot', false))
            ->get()->map(fn (User $user): array => [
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
    public function projects(Request $request): JsonResponse
    {
        $this->authorizeMonitoring();

        $sort = (string) $request->input('sort', 'default');
        $groupId = $request->integer('project_group_id');

        $q = Project::query()
            ->when($groupId, fn ($qq) => $qq->whereHas('groups', fn ($r) => $r->where('project_group_categories.id', $groupId)))
            ->withCount(['tasks', 'tasks as late_tasks_count' => fn ($qq) =>
                $qq->whereNotNull('due_at')->where('due_at', '<', now())->where('state', '!=', 'completed')])
            ->withMax(['tasks as last_completed_at' => fn ($qq) => $qq->where('state', 'completed')], 'completed_at');

        // مرتب‌سازی (آیتم #31)
        $q = match ($sort) {
            'last_task'   => $q->orderByDesc('last_completed_at'),
            'most_late'   => $q->orderByDesc('late_tasks_count'),
            'least_late'  => $q->orderBy('late_tasks_count'),
            'completed'   => $q->orderByDesc('progress_percent'),
            default       => $q->orderBy('created_at'),
        };

        $projects = $q->get()->map(fn (Project $project): array => [
            'id' => $project->id,
            'title' => $project->title,
            'status' => $project->status,
            'progress_percent' => (float) $project->progress_percent,
            'tasks_count' => $project->tasks_count,
            'late_tasks_count' => (int) ($project->late_tasks_count ?? 0),
            'last_completed_at' => $project->last_completed_at,
        ]);

        return $this->ok('مانیتورینگِ پروژه‌ها.', $projects);
    }

    /**
     * گروه‌بندیِ پروژه‌ها در مانیتورینگ (آیتم #39).
     *
     * بازگرداندنِ پروژه‌ها به‌تفکیکِ گروه‌بندی، برای breakdown chart.
     */
    public function projectsByGroup(): JsonResponse
    {
        $this->authorizeMonitoring();

        $groups = \App\Models\Tenant\ProjectGroupCategory::with(['projects' => fn ($q) =>
            $q->withCount('tasks')])->get();

        $rows = $groups->map(fn ($g) => [
            'id' => $g->id,
            'title' => $g->title,
            'color' => $g->color,
            'projects_count' => $g->projects->count(),
            'tasks_count' => $g->projects->sum('tasks_count'),
            'avg_progress' => round($g->projects->avg('progress_percent') ?? 0, 1),
        ]);

        return $this->ok('پروژه‌ها به‌تفکیکِ گروه‌بندی.', $rows);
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
            ->when($request->filled('board_column_id'), fn ($q) => $q->where('board_column_id', $request->integer('board_column_id')))
            ->when($request->filled('project_group_id'), fn ($q) =>
                $q->whereHas('project.groups', fn ($r) => $r->where('project_group_categories.id', $request->integer('project_group_id'))))
            ->when($request->filled('from'), fn ($q) => $q->where('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->where('created_at', '<=', $request->date('to')))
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

    /**
     * نمودارِ روزانهٔ فعالیت
     *
     * تعدادِ رویداد در هر روزِ ۳۰ روزِ گذشته برای رسم نمودارِ میله‌ای.
     *
     * @queryParam metric string required یکی از messages|letters|tasks_created|tasks_completed. Example: messages
     *
     * @response 200 {"success":true,"message":"نمودارِ فعالیت.","data":{"buckets":[{"date":"2026-05-01","count":12}]}}
     */
    public function chart(Request $request): JsonResponse
    {
        $this->authorizeMonitoring();

        $metric = $request->string('metric')->toString();
        $since = now()->subDays(30)->startOfDay();

        $query = match ($metric) {
            'letters' => Letter::query()->where('created_at', '>=', $since),
            'tasks_created' => Task::query()->where('created_at', '>=', $since),
            'tasks_completed' => Task::query()->where('state', 'completed')
                ->where('completed_at', '>=', $since),
            default => Message::query()->where('created_at', '>=', $since),
        };
        $dateColumn = $metric === 'tasks_completed' ? 'completed_at' : 'created_at';

        $rows = $query
            ->selectRaw('DATE(' . $dateColumn . ') as d, COUNT(*) as c')
            ->groupBy('d')
            ->pluck('c', 'd');

        $buckets = [];
        for ($i = 29; $i >= 0; $i--) {
            $d = now()->subDays($i)->format('Y-m-d');
            $buckets[] = ['date' => $d, 'count' => (int) ($rows[$d] ?? 0)];
        }

        return $this->ok('نمودارِ فعالیت.', ['buckets' => $buckets]);
    }

    /**
     * توزیعِ وضعیتِ وظایف (donut)
     *
     * @response 200 {"success":true,"message":"توزیعِ وظایف.","data":{"completed":120,"active":40,"late":18,"unassigned":22,"completion_rate":68}}
     */
    public function tasksDonut(): JsonResponse
    {
        $this->authorizeMonitoring();

        $completed = Task::where('state', 'completed')->count();
        $active = Task::where('state', 'active')->count();
        $late = Task::whereIn('state', ['active', 'paused'])
            ->whereNotNull('due_at')->where('due_at', '<', now())->count();
        $unassigned = Task::where('state', 'unassigned')->count();
        $total = max(1, $completed + $active + $late + $unassigned);

        return $this->ok('توزیعِ وظایف.', [
            'completed' => $completed,
            'active' => $active,
            'late' => $late,
            'unassigned' => $unassigned,
            'completion_rate' => (int) round(($completed / $total) * 100),
        ]);
    }

    /**
     * مانیتورینگِ پرونده‌های مشتری
     *
     * @response 200 {"success":true,"message":"پرونده‌های مشتری.","data":[]}
     */
    public function customers(): JsonResponse
    {
        $this->authorizeMonitoring();

        $rows = CustomerFile::query()
            ->with(['creator', 'members'])
            ->withCount(['callReports', 'salesOpportunities'])
            ->orderByDesc('created_at')
            ->paginate(30);

        $data = $rows->getCollection()->map(fn (CustomerFile $file): array => [
            'id' => $file->id,
            'title' => $file->title,
            'owner' => $file->creator
                ? trim($file->creator->first_name . ' ' . $file->creator->last_name)
                : null,
            'members_count' => $file->members->count(),
            'interactions_count' => $file->call_reports_count,
            'opportunities_count' => $file->sales_opportunities_count,
            'created_at' => $file->created_at?->toIso8601String(),
        ]);

        return $this->paginated('پرونده‌های مشتری.', $rows, $data);
    }

    /**
     * مانیتورینگِ صورت‌جلسات
     *
     * @response 200 {"success":true,"message":"صورت‌جلسات.","data":[]}
     */
    public function meetings(): JsonResponse
    {
        $this->authorizeMonitoring();

        $rows = MeetingMinute::query()
            ->with(['creator', 'project'])
            ->orderByDesc('held_at')
            ->paginate(30);

        $data = $rows->getCollection()->map(fn (MeetingMinute $meeting): array => [
            'id' => $meeting->id,
            'title' => $meeting->subject,
            'type' => $meeting->type,
            'state' => $meeting->state,
            'held_at' => $meeting->held_at?->toIso8601String(),
            'creator' => $meeting->creator
                ? trim($meeting->creator->first_name . ' ' . $meeting->creator->last_name)
                : null,
            'project' => $meeting->project ? [
                'id' => $meeting->project->id,
                'title' => $meeting->project->title,
            ] : null,
        ]);

        return $this->paginated('صورت‌جلسات.', $rows, $data);
    }

    /**
     * جزئیاتِ مانیتورینگِ یک عضو
     *
     * شامل سنجه‌های فعالیت در ۳۰ روزِ گذشته: پیام، نامه، وظیفه و حضور هفتگی.
     *
     * @urlParam user integer required شناسهٔ عضو. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ عضو.","data":{"id":1}}
     */
    public function memberDetail(User $user): JsonResponse
    {
        $this->authorizeMonitoring();
        $since = now()->subDays(30);

        return $this->ok('جزئیاتِ عضو.', [
            'id' => $user->id,
            'full_name' => trim($user->first_name . ' ' . $user->last_name),
            'mobile' => $user->mobile,
            'role' => $user->role,
            'position' => $user->organizationalPosition?->title,
            'presence_status' => $user->presence_status,
            'last_seen_at' => $user->last_seen_at?->toIso8601String(),
            'messages_30d' => Message::where('sender_id', $user->id)
                ->where('created_at', '>=', $since)->count(),
            'letters_30d' => Letter::where('author_id', $user->id)
                ->where('created_at', '>=', $since)->count(),
            'tasks_assigned' => $user->assignedTasks()->count(),
            'tasks_completed_30d' => $user->assignedTasks()
                ->where('state', 'completed')
                ->where('completed_at', '>=', $since)->count(),
            'tasks_late' => $user->assignedTasks()
                ->whereIn('state', ['active', 'paused'])
                ->whereNotNull('due_at')->where('due_at', '<', now())->count(),
            'customer_files' => CustomerFile::where('creator_id', $user->id)->count(),
            'notes' => Note::where('owner_id', $user->id)->count(),
        ]);
    }

    /* ─────────────── تحلیلگر (Analyzer) — F-MON-7..10 ─────────────── */

    /**
     * گزارشِ Drill-Down — فیلترهای ترکیبی روی وظایف.
     *
     * @queryParam project_id integer شناسهٔ پروژه. Example: 1
     * @queryParam member_id integer شناسهٔ عضو. Example: 1
     * @queryParam state string وضعیت. Example: active
     * @queryParam from string تاریخِ شروع (Y-m-d). Example: 2026-01-01
     * @queryParam to string تاریخِ پایان. Example: 2026-12-31
     */
    public function analyzerDrillDown(Request $request): JsonResponse
    {
        $this->authorizeMonitoring();
        $q = Task::query()->with(['project:id,title', 'assignees:id,first_name,last_name'])
            ->when($request->filled('project_id'), fn ($qq) => $qq->where('project_id', $request->integer('project_id')))
            ->when($request->filled('state'), fn ($qq) => $qq->where('state', $request->string('state')))
            ->when($request->filled('member_id'), fn ($qq) => $qq->whereHas('assignees', fn ($r) => $r->where('users.id', $request->integer('member_id'))))
            ->when($request->filled('from'), fn ($qq) => $qq->where('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($qq) => $qq->where('created_at', '<=', $request->date('to')));

        $rows = $q->latest()->limit(500)->get()->map(fn (Task $t) => [
            'id' => $t->id,
            'title' => $t->title,
            'state' => $t->state,
            'project_title' => $t->project?->title,
            'assignees' => $t->assignees->map(fn ($u) => trim($u->first_name . ' ' . $u->last_name))->all(),
            'due_at' => $t->due_at,
            'completed_at' => $t->completed_at,
            'created_at' => $t->created_at,
            'progress_percent' => (int) $t->progress_percent,
        ]);

        return $this->ok('فیلترهای Drill-Down.', [
            'total' => $rows->count(),
            'rows' => $rows,
        ]);
    }

    /**
     * گزارشِ روندِ پیشرفتِ کار — تعدادِ وظایفِ تکمیل‌شده در روز.
     *
     * @queryParam days integer (پیش‌فرض: 30) Example: 30
     */
    public function analyzerWorkProgress(Request $request): JsonResponse
    {
        $this->authorizeMonitoring();
        $days = max(7, min(90, (int) $request->input('days', 30)));
        $since = now()->subDays($days)->startOfDay();

        $rows = Task::query()
            ->where('state', 'completed')
            ->where('completed_at', '>=', $since)
            ->selectRaw('DATE(completed_at) as day, COUNT(*) as completed')
            ->groupBy('day')->orderBy('day')->pluck('completed', 'day');

        $created = Task::query()
            ->where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as created')
            ->groupBy('day')->orderBy('day')->pluck('created', 'day');

        $buckets = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = now()->subDays($i)->toDateString();
            $buckets[] = [
                'date' => $d,
                'completed' => (int) ($rows[$d] ?? 0),
                'created' => (int) ($created[$d] ?? 0),
            ];
        }

        return $this->ok('روندِ پیشرفت.', ['buckets' => $buckets]);
    }

    /**
     * گزارشِ ضرب‌الاجل‌ها — وظایفِ دارای تأخیر یا نزدیک به سررسید.
     */
    public function analyzerDeadlines(): JsonResponse
    {
        $this->authorizeMonitoring();

        $late = Task::query()->with(['project:id,title', 'assignees:id,first_name,last_name'])
            ->whereIn('state', ['active', 'paused', 'awaiting_approval'])
            ->whereNotNull('due_at')->where('due_at', '<', now())
            ->orderBy('due_at')->limit(50)->get();

        $soon = Task::query()->with(['project:id,title', 'assignees:id,first_name,last_name'])
            ->whereIn('state', ['active', 'paused', 'awaiting_approval'])
            ->whereNotNull('due_at')
            ->whereBetween('due_at', [now(), now()->addDays(7)])
            ->orderBy('due_at')->limit(50)->get();

        $shape = fn (Task $t) => [
            'id' => $t->id,
            'title' => $t->title,
            'state' => $t->state,
            'project_title' => $t->project?->title,
            'assignees' => $t->assignees->map(fn ($u) => trim($u->first_name . ' ' . $u->last_name))->all(),
            'due_at' => $t->due_at,
            'days_overdue' => $t->due_at && $t->due_at->isPast() ? (int) $t->due_at->diffInDays(now()) : 0,
        ];

        return $this->ok('گزارشِ سررسید.', [
            'late' => $late->map($shape)->values(),
            'soon' => $soon->map($shape)->values(),
            'summary' => [
                'late_count' => $late->count(),
                'soon_count' => $soon->count(),
            ],
        ]);
    }

    /**
     * گزارشِ زمانِ حلِ مسئله — میانگینِ روزهای تکمیل‌شدن بر اساسِ عضو.
     */
    public function analyzerTimeToResolve(): JsonResponse
    {
        $this->authorizeMonitoring();
        $since = now()->subDays(90);

        $rows = User::query()
            ->select('users.id', 'users.first_name', 'users.last_name')
            ->where('users.status', 'active')
            ->where(fn ($q) => $q->whereNull('is_bot')->orWhere('is_bot', false))
            ->get()
            ->map(function (User $u) use ($since) {
                $tasks = $u->assignedTasks()
                    ->where('state', 'completed')
                    ->where('completed_at', '>=', $since)
                    ->whereNotNull('completed_at')
                    ->get(['id', 'created_at', 'completed_at']);
                if ($tasks->isEmpty()) {
                    return null;
                }
                $sum = 0; $n = 0;
                foreach ($tasks as $t) {
                    if (! $t->created_at || ! $t->completed_at) continue;
                    $sum += abs($t->created_at->diffInHours($t->completed_at));
                    $n++;
                }
                if ($n === 0) return null;
                $avg_hours = round($sum / $n, 1);

                return [
                    'id' => $u->id,
                    'full_name' => trim($u->first_name . ' ' . $u->last_name),
                    'tasks_resolved' => $n,
                    'avg_hours' => $avg_hours,
                    'avg_days' => round($avg_hours / 24, 1),
                ];
            })
            ->filter()
            ->sortBy('avg_hours')
            ->values();

        return $this->ok('زمانِ حلِ مسئله.', ['members' => $rows]);
    }

    /** بررسیِ مجوزِ دسترسی به مانیتورینگ. */
    private function authorizeMonitoring(): void
    {
        $user = auth('api')->user();
        $allowed = in_array($user->role, ['owner', 'admin'], true) || $user->hasPermission('monitoring');

        abort_unless($allowed, 403, 'برای دسترسی به مانیتورینگ مجوز ندارید.');
    }
}
