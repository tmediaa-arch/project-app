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

    /** بررسیِ مجوزِ دسترسی به مانیتورینگ. */
    private function authorizeMonitoring(): void
    {
        $user = auth('api')->user();
        $allowed = in_array($user->role, ['owner', 'admin'], true) || $user->hasPermission('monitoring');

        abort_unless($allowed, 403, 'برای دسترسی به مانیتورینگ مجوز ندارید.');
    }
}
