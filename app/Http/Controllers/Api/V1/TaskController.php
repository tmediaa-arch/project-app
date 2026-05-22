<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\TaskResource;
use App\Http\Resources\UserSummaryResource;
use App\Models\Tenant\Project;
use App\Models\Tenant\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۶) وظایف
 *
 * مدیریتِ وظایف — واحدِ کار. هر وظیفه به یک پروژه تعلق دارد و کاربر فقط
 * وظایفِ پروژه‌هایی را می‌بیند که عضوِ آن‌هاست.
 *
 * @authenticated
 */
class TaskController extends ApiController
{
    /**
     * فهرستِ وظایف
     *
     * @queryParam project_id integer فیلتر بر اساس پروژه. Example: 1
     * @queryParam state string فیلتر بر اساس وضعیت (unassigned/active/awaiting_approval/completed). Example: active
     * @queryParam page integer شمارهٔ صفحه. Example: 1
     *
     * @response 200 {"success":true,"message":"فهرستِ وظایف.","data":[{"id":1,"title":"طراحیِ صفحهٔ ورود","state":"active","progress_percent":30}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(Request $request): JsonResponse
    {
        $projectIds = auth('api')->user()->projects()->pluck('projects.id');

        $tasks = Task::whereIn('project_id', $projectIds)
            ->when($request->filled('project_id'), fn ($q) => $q->where('project_id', $request->integer('project_id')))
            ->when($request->filled('state'), fn ($q) => $q->where('state', $request->string('state')))
            ->when(
                $request->boolean('mine'),
                fn ($q) => $q->whereHas('assignees', fn ($a) => $a->where('users.id', auth('api')->id())),
            )
            ->when(
                $request->boolean('delegated'),
                // وظایفی که خودِ کاربر ساخته اما شخصِ دیگری مسئولِ آن است.
                fn ($q) => $q->where('creator_id', auth('api')->id())
                    ->whereDoesntHave('assignees', fn ($a) => $a->where('users.id', auth('api')->id()))
                    ->whereHas('assignees'),
            )
            ->with(['creator', 'assignees', 'project', 'recurrenceRule'])
            ->latest()
            ->paginate(50);

        return $this->paginated('فهرستِ وظایف.', $tasks, TaskResource::collection($tasks));
    }

    /**
     * ساختِ وظیفه
     *
     * @bodyParam project_id integer required شناسهٔ پروژهٔ مالک. Example: 1
     * @bodyParam title string required عنوانِ وظیفه. Example: طراحیِ صفحهٔ ورود
     * @bodyParam description string توضیحات. Example: شاملِ نسخهٔ موبایل
     * @bodyParam board_column_id integer شناسهٔ ستونِ بُرد. Example: 2
     * @bodyParam phase_id integer شناسهٔ فازِ گانت. Example: 1
     * @bodyParam due_at string تاریخ سررسید (ISO 8601). Example: 2026-06-01T12:00:00Z
     * @bodyParam weight number وزنِ وظیفه. Example: 3
     * @bodyParam assignee_ids integer[] شناسهٔ کاربرانِ انجام‌دهنده. Example: [1,2]
     *
     * @response 201 {"success":true,"message":"وظیفه ساخته شد.","data":{"id":1,"title":"طراحیِ صفحهٔ ورود","state":"active"}}
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'project_id' => ['required', 'integer'],
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'board_column_id' => ['nullable', 'integer'],
            'phase_id' => ['nullable', 'integer'],
            'due_at' => ['nullable', 'date'],
            'reminder_at' => ['nullable', 'date'],
            'weight' => ['nullable', 'numeric'],
            'assignee_ids' => ['nullable', 'array'],
            'assignee_ids.*' => ['integer'],
            'from_template_id' => ['nullable', 'integer'],
        ]);

        // اگر from_template_id داده شد، فیلدهای از‌قلم‌افتاده را از الگو می‌گیریم.
        if (! empty($data['from_template_id'])) {
            $template = Task::where('id', $data['from_template_id'])->where('is_template', true)->first();
            if ($template !== null) {
                $data['title'] ??= $template->title;
                $data['description'] ??= $template->description;
                $data['weight'] ??= $template->weight;
                $data['phase_id'] ??= $template->phase_id;
            }
        }

        abort_if(empty($data['title']), 422, 'عنوانِ وظیفه الزامی است.');

        $project = Project::findOrFail($data['project_id']);
        $this->authorizeProject($project);

        $assigneeIds = $data['assignee_ids'] ?? [];

        $task = Task::create([
            'project_id' => $project->id,
            'creator_id' => auth('api')->id(),
            'board_column_id' => $data['board_column_id'] ?? null,
            'phase_id' => $data['phase_id'] ?? null,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'due_at' => $data['due_at'] ?? null,
            'reminder_at' => $data['reminder_at'] ?? null,
            // وزن فقط در پلنِ پیشرفته / تجاری مجاز است (آیتم #8)
            'weight' => app(\App\Services\PlanFeatureService::class)->hasFeature('weighted_progress')
                ? ($data['weight'] ?? null)
                : null,
            'state' => $assigneeIds === [] ? 'unassigned' : 'active',
            'is_shared' => count($assigneeIds) > 1,
        ]);

        foreach ($assigneeIds as $userId) {
            $task->taskAssignees()->create([
                'user_id' => $userId,
                'role' => 'assignee',
                'assigned_at' => now(),
            ]);
        }

        return $this->created('وظیفه ساخته شد.', TaskResource::make($task->load('creator', 'assignees')));
    }

    /**
     * نمایشِ یک وظیفه
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ وظیفه.","data":{"id":1,"title":"طراحیِ صفحهٔ ورود","state":"active"}}
     */
    public function show(Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        return $this->ok('جزئیاتِ وظیفه.', TaskResource::make(
            $task->load('creator', 'assignees', 'project'),
        ));
    }

    /**
     * ویرایشِ وظیفه
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     * @bodyParam title string عنوان. Example: عنوانِ تازه
     * @bodyParam description string توضیحات.
     * @bodyParam progress_percent integer درصد پیشرفت (۰ تا ۱۰۰). Example: 50
     * @bodyParam board_column_id integer جابه‌جایی به ستونِ دیگر. Example: 3
     * @bodyParam due_at string تاریخ سررسید.
     *
     * @response 200 {"success":true,"message":"وظیفه به‌روزرسانی شد."}
     */
    public function update(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'progress_percent' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'board_column_id' => ['sometimes', 'nullable', 'integer'],
            'phase_id' => ['sometimes', 'nullable', 'integer'],
            'due_at' => ['sometimes', 'nullable', 'date'],
            'reminder_at' => ['sometimes', 'nullable', 'date'],
            'weight' => ['sometimes', 'nullable', 'numeric'],
        ]);

        $task->update($data);

        return $this->ok('وظیفه به‌روزرسانی شد.', TaskResource::make($task));
    }

    /**
     * حذفِ وظیفه
     *
     * حذفِ نرم؛ وظیفه قابلِ بازیابی است.
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     *
     * @response 200 {"success":true,"message":"وظیفه حذف شد."}
     */
    public function destroy(Task $task): JsonResponse
    {
        $this->authorizeTask($task);
        $task->delete();

        return $this->ok('وظیفه حذف شد.');
    }

    /**
     * تکمیلِ وظیفه
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     *
     * @response 200 {"success":true,"message":"وظیفه تکمیل شد.","data":{"id":1,"state":"completed","progress_percent":100}}
     */
    public function complete(Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        // پیش‌نیازِ ناتمام، تکمیلِ وظیفهٔ وابسته را مسدود می‌کند (F-GANTT-4).
        abort_if(
            $task->prerequisites()->where('state', '!=', 'completed')->exists(),
            422,
            'تا تکمیلِ همهٔ وظایفِ پیش‌نیاز، این وظیفه قابلِ تکمیل نیست.',
        );

        $task->update([
            'state' => 'completed',
            'progress_percent' => 100,
            'completed_at' => now(),
        ]);

        $this->logActivity($task, 'completed', 'وظیفه تکمیل شد.');

        return $this->ok('وظیفه تکمیل شد.', TaskResource::make($task));
    }

    /**
     * تخصیصِ انجام‌دهنده
     *
     * افزودنِ کاربران به‌عنوان انجام‌دهنده یا تأییدکنندهٔ وظیفه.
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     * @bodyParam user_ids integer[] required شناسهٔ کاربران. Example: [2,3]
     * @bodyParam role string نقش (assignee یا approver). Example: assignee
     *
     * @response 200 {"success":true,"message":"انجام‌دهندگان به‌روزرسانی شدند."}
     */
    public function assign(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'user_ids' => ['required', 'array', 'min:1'],
            'user_ids.*' => ['integer'],
            'role' => ['nullable', 'in:assignee,approver'],
        ]);

        $role = $data['role'] ?? 'assignee';

        foreach ($data['user_ids'] as $userId) {
            $task->taskAssignees()->firstOrCreate(
                ['user_id' => $userId, 'role' => $role],
                ['assigned_at' => now()],
            );
        }

        if ($task->state === 'unassigned') {
            $task->update(['state' => 'active']);
        }

        return $this->ok('انجام‌دهندگان به‌روزرسانی شدند.', TaskResource::make($task->load('assignees')));
    }

    /**
     * فهرستِ گزارش‌های وظیفه
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     *
     * @response 200 {"success":true,"message":"گزارش‌های وظیفه.","data":[{"id":1,"body":"بخشِ اول انجام شد","created_at":"2026-05-17T10:00:00+00:00"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function reports(Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $reports = $task->reports()->with('author')->latest()->paginate(20);

        return $this->paginated('گزارش‌های وظیفه.', $reports, collect($reports->items())->map(fn ($r): array => [
            'id' => $r->id,
            'body' => $r->body,
            'reply_to_report_id' => $r->reply_to_report_id,
            'author' => UserSummaryResource::make($r->author),
            'created_at' => $r->created_at?->toIso8601String(),
        ]));
    }

    /**
     * ثبتِ گزارشِ پیشرفت
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     * @bodyParam body string required متنِ گزارش. Example: بخشِ اول کامل شد.
     * @bodyParam reply_to_report_id integer پاسخ به یک گزارشِ پیشین. Example: 4
     *
     * @response 201 {"success":true,"message":"گزارش ثبت شد.","data":{"id":5,"body":"بخشِ اول کامل شد."}}
     */
    public function addReport(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'body' => ['required', 'string'],
            'reply_to_report_id' => ['nullable', 'integer'],
        ]);

        $report = $task->reports()->create([
            'author_id' => auth('api')->id(),
            'body' => $data['body'],
            'reply_to_report_id' => $data['reply_to_report_id'] ?? null,
        ]);

        return $this->created('گزارش ثبت شد.', [
            'id' => $report->id,
            'body' => $report->body,
            'created_at' => $report->created_at?->toIso8601String(),
        ]);
    }

    /**
     * فهرستِ ردیف‌های چک‌لیست
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     *
     * @response 200 {"success":true,"message":"چک‌لیستِ وظیفه.","data":[{"id":1,"text":"نسخهٔ موبایل","is_done":false}]}
     */
    public function checklist(Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        return $this->ok('چک‌لیستِ وظیفه.', $task->checklistItems()->get(['id', 'text', 'is_done', 'position']));
    }

    /**
     * افزودنِ ردیفِ چک‌لیست
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     * @bodyParam text string required متنِ ردیف. Example: تستِ نهایی
     *
     * @response 201 {"success":true,"message":"ردیفِ چک‌لیست افزوده شد.","data":{"id":2,"text":"تستِ نهایی","is_done":false}}
     */
    public function addChecklistItem(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTask($task);
        $data = $request->validate(['text' => ['required', 'string', 'max:255']]);

        $item = $task->checklistItems()->create([
            'text' => $data['text'],
            'position' => $task->checklistItems()->count(),
        ]);

        return $this->created('ردیفِ چک‌لیست افزوده شد.', [
            'id' => $item->id, 'text' => $item->text, 'is_done' => false,
        ]);
    }

    /**
     * تغییرِ وضعیتِ ردیفِ چک‌لیست
     *
     * تیک‌زدن/برداشتنِ تیکِ یک ردیف. تیک‌خوردنِ همهٔ ردیف‌ها وظیفه را تکمیل می‌کند.
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     * @urlParam item integer required شناسهٔ ردیفِ چک‌لیست. Example: 2
     * @bodyParam is_done boolean required وضعیتِ تازه. Example: true
     *
     * @response 200 {"success":true,"message":"ردیفِ چک‌لیست به‌روزرسانی شد."}
     */
    public function toggleChecklistItem(Request $request, Task $task, int $item): JsonResponse
    {
        $this->authorizeTask($task);
        $data = $request->validate(['is_done' => ['required', 'boolean']]);

        $checklistItem = $task->checklistItems()->findOrFail($item);
        $checklistItem->update([
            'is_done' => $data['is_done'],
            'completed_by_user_id' => $data['is_done'] ? auth('api')->id() : null,
            'completed_at' => $data['is_done'] ? now() : null,
        ]);

        // اگر همهٔ ردیف‌ها تیک خوردند، وظیفه تکمیل می‌شود.
        if ($task->checklistItems()->where('is_done', false)->doesntExist()) {
            $task->update(['state' => 'completed', 'progress_percent' => 100, 'completed_at' => now()]);
        }

        return $this->ok('ردیفِ چک‌لیست به‌روزرسانی شد.');
    }

    /**
     * تنظیمِ قاعدهٔ تکرارِ خودکار برای وظیفه
     *
     * یک قاعدهٔ تکرار برای وظیفه می‌سازد یا به‌روز می‌کند. هر وظیفه فقط
     * یک قاعدهٔ تکرار دارد (یک‌به‌یک).
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     * @bodyParam frequency string required الگوی تکرار (daily/weekly/monthly/custom). Example: weekly
     * @bodyParam interval integer فاصلهٔ تکرار (پیش‌فرض ۱). Example: 1
     * @bodyParam end_condition string شرطِ پایان (never/count/date). Example: count
     * @bodyParam end_count integer تعدادِ تکرار تا پایان. Example: 10
     * @bodyParam end_date string تاریخِ پایان. Example: 2026-06-30
     *
     * @response 200 {"success":true,"message":"قاعدهٔ تکرار ذخیره شد."}
     */
    public function setRecurrence(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $data = $request->validate([
            'frequency' => ['required', 'in:daily,weekly,monthly,custom'],
            'interval' => ['nullable', 'integer', 'min:1', 'max:365'],
            'end_condition' => ['nullable', 'in:never,count,date'],
            'end_count' => ['nullable', 'integer', 'min:1'],
            'end_date' => ['nullable', 'date'],
        ]);

        $task->recurrenceRule()->updateOrCreate(
            ['task_id' => $task->id],
            [
                'frequency' => $data['frequency'],
                'interval' => $data['interval'] ?? 1,
                'end_condition' => $data['end_condition'] ?? 'never',
                'end_count' => $data['end_count'] ?? null,
                'end_date' => $data['end_date'] ?? null,
            ],
        );

        return $this->ok('قاعدهٔ تکرار ذخیره شد.');
    }

    /**
     * حذفِ قاعدهٔ تکرارِ وظیفه
     */
    public function clearRecurrence(Task $task): JsonResponse
    {
        $this->authorizeTask($task);
        $task->recurrenceRule()->delete();

        return $this->ok('قاعدهٔ تکرار حذف شد.');
    }

    /**
     * بازگشاییِ وظیفهٔ تکمیل‌شده
     *
     * وضعیتِ active را برمی‌گرداند و درصدِ پیشرفت را به ۵۰٪ تنظیم می‌کند.
     */
    public function reopen(Task $task): JsonResponse
    {
        $this->authorizeTask($task);
        abort_unless($task->state === 'completed', 422, 'فقط وظیفهٔ تکمیل‌شده قابلِ بازگشایی است.');

        $task->update([
            'state' => 'active',
            'progress_percent' => 50,
            'completed_at' => null,
        ]);

        $this->logActivity($task, 'reopened', 'وظیفه بازگشایی شد.');

        return $this->ok('وظیفه بازگشایی شد.', TaskResource::make($task));
    }

    /**
     * ذخیرهٔ وظیفهٔ جاری به‌عنوانِ الگو
     *
     * @bodyParam title string عنوانِ الگو (اختیاری — پیش‌فرض عنوانِ وظیفه).
     */
    public function saveAsTemplate(Request $request, Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $title = $request->input('title') ?? $task->title;

        $template = Task::create([
            'project_id' => $task->project_id,
            'creator_id' => auth('api')->id(),
            'phase_id' => $task->phase_id,
            'title' => $title,
            'description' => $task->description,
            'weight' => $task->weight,
            'state' => 'unassigned',
            'is_template' => true,
        ]);

        return $this->created('الگو ذخیره شد.', TaskResource::make($template));
    }

    /**
     * فهرستِ الگوهای وظیفه
     *
     * @queryParam project_id integer فیلتر بر اساس پروژه. Example: 1
     */
    public function templates(Request $request): JsonResponse
    {
        $projectIds = auth('api')->user()->projects()->pluck('projects.id');

        $templates = Task::query()
            ->where('is_template', true)
            ->whereIn('project_id', $projectIds)
            ->when($request->filled('project_id'), fn ($q) => $q->where('project_id', $request->integer('project_id')))
            ->with(['project', 'creator'])
            ->latest()
            ->limit(100)
            ->get();

        return $this->ok('الگوهای وظیفه.', TaskResource::collection($templates)->resolve());
    }

    /**
     * سابقهٔ تغییراتِ وظیفه
     *
     * @urlParam task integer required شناسهٔ وظیفه. Example: 1
     */
    public function history(Task $task): JsonResponse
    {
        $this->authorizeTask($task);

        $logs = $task->activityLogs()
            ->with('actor')
            ->latest('created_at')
            ->limit(50)
            ->get()
            ->map(fn ($log): array => [
                'id' => $log->id,
                'action' => $log->action,
                'description' => $log->description,
                'changes' => $log->changes,
                'is_revertable' => (bool) $log->is_revertable,
                'created_at' => $log->created_at?->toIso8601String(),
                'actor' => $log->actor ? [
                    'id' => $log->actor->id,
                    'full_name' => trim(($log->actor->first_name ?? '') . ' ' . ($log->actor->last_name ?? '')),
                ] : null,
            ])
            ->all();

        return $this->ok('سابقهٔ وظیفه.', $logs);
    }

    /**
     * حذفِ یک انجام‌دهنده/تأییدکننده از وظیفه
     */
    public function unassign(Task $task, int $user): JsonResponse
    {
        $this->authorizeTask($task);
        $task->taskAssignees()->where('user_id', $user)->delete();

        $remaining = $task->taskAssignees()->where('role', 'assignee')->count();
        if ($remaining === 0 && $task->state === 'active') {
            $task->update(['state' => 'unassigned']);
        }

        return $this->ok('انجام‌دهنده حذف شد.');
    }

    /** درجِ یک رکوردِ ActivityLog برای وظیفه. */
    private function logActivity(Task $task, string $action, ?string $description = null, array $changes = []): void
    {
        $task->activityLogs()->create([
            'actor_id' => auth('api')->id(),
            'action' => $action,
            'description' => $description,
            'changes' => $changes ?: null,
            'is_revertable' => false,
            'created_at' => now(),
        ]);
    }

    /** بررسیِ دسترسیِ کاربر به وظیفه از طریقِ عضویت در پروژهٔ آن. */
    private function authorizeTask(Task $task): void
    {
        $this->authorizeProject($task->project);
    }

    /** بررسیِ عضویتِ کاربرِ جاری در پروژه. */
    private function authorizeProject(Project $project): void
    {
        abort_unless(
            $project->members()->whereKey(auth('api')->id())->exists(),
            403,
            'به این پروژه دسترسی ندارید.',
        );
    }
}
