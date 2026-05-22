<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\ProjectResource;
use App\Http\Resources\UserSummaryResource;
use App\Models\Tenant\Pin;
use App\Models\Tenant\Project;
use App\Services\ProjectProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۵) پروژه‌ها
 *
 * مدیریتِ پروژه‌ها — ظرفِ وظایف. کاربر فقط پروژه‌هایی را می‌بیند که عضوِ
 * آن‌هاست.
 *
 * @authenticated
 */
class ProjectController extends ApiController
{
    /**
     * فهرستِ پروژه‌ها
     *
     * پروژه‌هایی که کاربرِ جاری عضوِ آن‌هاست.
     *
     * @queryParam status string فیلتر بر اساس وضعیت (active/archived). Example: active
     * @queryParam page integer شمارهٔ صفحه. Example: 1
     *
     * @response 200 {"success":true,"message":"فهرستِ پروژه‌ها.","data":[{"id":1,"title":"پروژهٔ نمونه","status":"active","progress_percent":40}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function index(Request $request): JsonResponse
    {
        $projects = auth('api')->user()->projects()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->withCount(['projectMembers', 'tasks'])
            ->latest('projects.created_at')
            ->paginate(20);

        return $this->paginated('فهرستِ پروژه‌ها.', $projects, ProjectResource::collection($projects));
    }

    /**
     * ساختِ پروژه
     *
     * پروژهٔ تازه را می‌سازد، کاربرِ جاری را مدیرِ آن می‌کند و یک بُردِ
     * کانبان با سه ستونِ پیش‌فرض ایجاد می‌کند.
     *
     * @bodyParam title string required عنوانِ پروژه. Example: بازطراحیِ وب‌سایت
     * @bodyParam description string توضیحات. Example: کارهای فاز اول
     * @bodyParam color string رنگِ HEX. Example: #2563eb
     * @bodyParam type string نوع (simple یا advanced). Example: simple
     *
     * @response 201 {"success":true,"message":"پروژه ساخته شد.","data":{"id":1,"title":"بازطراحیِ وب‌سایت","status":"active"}}
     */
    public function store(Request $request): JsonResponse
    {
        $this->assertNotGuest('کاربرِ مهمان نمی‌تواند پروژه بسازد.');

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:9'],
            'type' => ['nullable', 'in:simple,advanced'],
        ]);

        $user = auth('api')->user();

        $project = Project::create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'color' => $data['color'] ?? '#2563eb',
            'type' => $data['type'] ?? 'simple',
            'status' => 'active',
            'creator_id' => $user->id,
        ]);

        $project->projectMembers()->create([
            'user_id' => $user->id,
            'role' => 'manager',
            'joined_at' => now(),
        ]);

        $board = $project->board()->create([]);
        foreach (['انجام‌نشده', 'درحال‌انجام', 'انجام‌شده'] as $index => $title) {
            $board->columns()->create([
                'title' => $title,
                'preset_type' => 'kanban',
                'position' => $index,
                'is_done_column' => $index === 2,
            ]);
        }

        // گفتگوی پیش‌فرضِ پروژه — فقط در صورتی که پلن، ویژگیِ `project_chat` را داشته باشد.
        if (app(\App\Services\PlanFeatureService::class)->hasFeature('project_chat')) {
            $conversation = \App\Models\Tenant\Conversation::create([
                'type' => 'group',
                'title' => $project->title,
                'creator_id' => $user->id,
                'project_id' => $project->id,
            ]);
            $conversation->members()->create([
                'user_id' => $user->id,
                'role' => 'owner',
                'joined_at' => now(),
            ]);
        }

        return $this->created('پروژه ساخته شد.', ProjectResource::make($project));
    }

    /**
     * نمایشِ یک پروژه
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     *
     * @response 200 {"success":true,"message":"جزئیاتِ پروژه.","data":{"id":1,"title":"پروژهٔ نمونه","status":"active"}}
     * @response 403 {"success":false,"message":"به این پروژه دسترسی ندارید."}
     */
    public function show(Project $project): JsonResponse
    {
        $this->authorizeMember($project);

        $project->loadCount(['projectMembers', 'tasks'])->load('creator', 'members');

        return $this->ok('جزئیاتِ پروژه.', ProjectResource::make($project));
    }

    /**
     * فعال‌سازی گفتگوی پروژه — فقط در صورتی که پلن ویژگیِ `project_chat` را داشته باشد.
     *
     * @response 200 {"success":true,"message":"گفتگو فعال شد.","data":{"conversation_id":12}}
     * @response 402 scenario="ویژگیِ پلن غیرفعال" {"success":false,"message":"این قابلیت در پلنِ فعلی وجود ندارد."}
     */
    public function enableChat(Project $project): JsonResponse
    {
        $this->authorizeManager($project);

        if (! app(\App\Services\PlanFeatureService::class)->hasFeature('project_chat')) {
            return $this->fail('قابلیتِ «گفتگوی پروژه» در پلنِ فعلی فعال نیست.', 402);
        }

        $conv = \App\Models\Tenant\Conversation::where('project_id', $project->id)->first();
        if ($conv === null) {
            $conv = \App\Models\Tenant\Conversation::create([
                'type' => 'group',
                'title' => $project->title,
                'creator_id' => auth('api')->id(),
                'project_id' => $project->id,
            ]);
        }

        // افزودنِ همهٔ اعضای پروژه به گفتگو (در صورتِ نبودن)
        $memberIds = $project->projectMembers()->pluck('user_id')->all();
        $existing = $conv->members()->pluck('user_id')->all();
        foreach ($memberIds as $uid) {
            if (! in_array($uid, $existing, true)) {
                $conv->members()->create([
                    'user_id' => $uid,
                    'role' => $uid === auth('api')->id() ? 'owner' : 'member',
                    'joined_at' => now(),
                ]);
            }
        }

        return $this->ok('گفتگو فعال شد.', ['conversation_id' => $conv->id]);
    }

    /**
     * فایل‌های پیوست‌شدهٔ پروژه — تمامِ Attachmentهای متعلق به وظایفِ پروژه.
     * با فیلترِ نوع (image/video/document) و جستجوی نامِ فایل.
     *
     * آیتم‌های ممیزی: #16، #75، #76
     *
     * @queryParam type string فیلتر بر اساسِ mime: image|video|document
     * @queryParam search string جستجو در نامِ فایل
     */
    public function files(Request $request, Project $project): JsonResponse
    {
        $this->authorizeMember($project);
        $type = (string) $request->input('type', '');
        $search = (string) $request->input('search', '');

        // پیوست‌های وظایفِ پروژه
        $taskIds = $project->tasks()->pluck('id');
        $attachments = \App\Models\Tenant\Attachment::query()
            ->where('attachable_type', \App\Models\Tenant\Task::class)
            ->whereIn('attachable_id', $taskIds)
            ->when($search !== '', fn ($q) => $q->where('original_name', 'like', "%{$search}%"))
            ->when($type === 'image', fn ($q) => $q->where('mime_type', 'like', 'image/%'))
            ->when($type === 'video', fn ($q) => $q->where('mime_type', 'like', 'video/%'))
            ->when($type === 'document', fn ($q) => $q->where(function ($qq) {
                $qq->where('mime_type', 'like', 'application/%')
                   ->orWhere('mime_type', 'like', 'text/%');
            }))
            ->latest()
            ->limit(200)
            ->get();

        $rows = $attachments->map(fn ($a) => [
            'id' => $a->id,
            'original_name' => $a->original_name,
            'mime_type' => $a->mime_type,
            'size_bytes' => (int) $a->size_bytes,
            'task_id' => $a->attachable_id,
            'url' => $a->path ? \Illuminate\Support\Facades\Storage::disk($a->disk)->url($a->path) : null,
            'created_at' => $a->created_at?->toIso8601String(),
        ]);

        return $this->ok('فایل‌های پروژه.', [
            'total' => $rows->count(),
            'files' => $rows,
        ]);
    }


    /**
     * ویرایشِ پروژه
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     * @bodyParam title string عنوان. Example: عنوانِ تازه
     * @bodyParam description string توضیحات. Example: توضیحِ تازه
     * @bodyParam color string رنگِ HEX. Example: #7c3aed
     * @bodyParam advanced_settings object تنظیماتِ پیشرفته (JSON).
     *
     * @response 200 {"success":true,"message":"پروژه به‌روزرسانی شد."}
     */
    public function update(Request $request, Project $project, ProjectProgressService $progress): JsonResponse
    {
        $this->authorizeManager($project);

        $data = $request->validate([
            'title' => ['sometimes', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'color' => ['sometimes', 'string', 'max:9'],
            'advanced_settings' => ['sometimes', 'array'],
        ]);

        $project->update($data);

        // تغییرِ سوییچ‌های پیشرفتِ وزنی، نتیجهٔ کش‌شده را بی‌اعتبار می‌کند.
        if (array_key_exists('advanced_settings', $data)) {
            $progress->recompute($project);
        }

        return $this->ok('پروژه به‌روزرسانی شد.', ProjectResource::make($project));
    }

    /**
     * آرشیوِ پروژه
     *
     * پروژه آرشیو می‌شود (حذف نمی‌شود).
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     *
     * @response 200 {"success":true,"message":"پروژه آرشیو شد."}
     */
    public function archive(Project $project): JsonResponse
    {
        $this->authorizeManager($project);

        $project->update([
            'status' => 'archived',
            'archived_at' => now(),
            'archived_by_user_id' => auth('api')->id(),
        ]);

        return $this->ok('پروژه آرشیو شد.', ProjectResource::make($project));
    }

    /**
     * فهرستِ اعضای پروژه
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     *
     * @response 200 {"success":true,"message":"اعضای پروژه.","data":[{"id":1,"full_name":"علی رضایی","role":"owner"}]}
     */
    public function members(Project $project): JsonResponse
    {
        $this->authorizeMember($project);

        $rows = $project->projectMembers()->with('user:id,first_name,last_name')->get()
            ->map(fn ($pm) => [
                'id' => $pm->user_id,
                'full_name' => trim(($pm->user->first_name ?? '') . ' ' . ($pm->user->last_name ?? '')),
                'role' => $pm->role,
                'joined_at' => $pm->joined_at?->toIso8601String(),
            ]);

        return $this->ok('اعضای پروژه.', $rows);
    }

    /** افزودنِ عضو به پروژه (#2). */
    public function addMember(\Illuminate\Http\Request $request, Project $project): JsonResponse
    {
        $this->authorizeManager($project);
        $data = $request->validate([
            'user_id' => ['required', 'integer'],
            'role' => ['nullable', 'in:manager,member,guest'],
        ]);

        // اگر قبلاً عضو است، خطا
        if ($project->projectMembers()->where('user_id', $data['user_id'])->exists()) {
            return $this->fail('این کاربر قبلاً عضوِ پروژه است.', 409);
        }

        $project->projectMembers()->create([
            'user_id' => $data['user_id'],
            'role' => $data['role'] ?? 'member',
            'joined_at' => now(),
        ]);

        // اگر گفتگوی پروژه وجود دارد، عضو را اضافه کن
        $conv = \App\Models\Tenant\Conversation::where('project_id', $project->id)->first();
        if ($conv && ! $conv->members()->where('user_id', $data['user_id'])->exists()) {
            $conv->members()->create([
                'user_id' => $data['user_id'],
                'role' => 'member',
                'joined_at' => now(),
            ]);
        }

        return $this->ok('عضو افزوده شد.');
    }

    /** حذفِ عضو از پروژه (#2). */
    public function removeMember(Project $project, int $user): JsonResponse
    {
        $this->authorizeManager($project);
        $pm = $project->projectMembers()->where('user_id', $user)->firstOrFail();
        if ($pm->role === 'manager') {
            return $this->fail('مدیرِ پروژه را نمی‌توان حذف کرد.', 422);
        }
        $pm->delete();

        return $this->ok('عضو حذف شد.');
    }

    /**
     * پین‌کردنِ پروژه
     *
     * پروژه را برای کاربرِ جاری پین می‌کند (حداکثر ۳ پین).
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     *
     * @response 200 {"success":true,"message":"پروژه پین شد."}
     * @response 422 scenario="عبور از سقف" {"success":false,"message":"حداکثر ۳ پروژه قابلِ پین است."}
     */
    public function pin(Project $project): JsonResponse
    {
        $this->authorizeMember($project);
        $user = auth('api')->user();

        $pinned = Pin::where('user_id', $user->id)
            ->where('pinnable_type', Project::class)
            ->count();

        if ($pinned >= 3) {
            return $this->fail('حداکثر ۳ پروژه قابلِ پین است.', 422);
        }

        Pin::firstOrCreate([
            'user_id' => $user->id,
            'pinnable_type' => Project::class,
            'pinnable_id' => $project->id,
        ], ['created_at' => now()]);

        return $this->ok('پروژه پین شد.');
    }

    /**
     * برداشتنِ پینِ پروژه
     *
     * @urlParam project integer required شناسهٔ پروژه. Example: 1
     *
     * @response 200 {"success":true,"message":"پینِ پروژه برداشته شد."}
     */
    public function unpin(Project $project): JsonResponse
    {
        Pin::where('user_id', auth('api')->id())
            ->where('pinnable_type', Project::class)
            ->where('pinnable_id', $project->id)
            ->delete();

        return $this->ok('پینِ پروژه برداشته شد.');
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
    /**
     * کپیِ یک پروژه به یک پروژهٔ تازه
     *
     * عناصرِ انتخابی (فازها، ستون‌های بُرد، وظایف، اعضا) کپی می‌شوند.
     *
     * @bodyParam title string required عنوانِ پروژهٔ تازه. Example: کپی از پروژه ملت
     * @bodyParam include_phases boolean کپیِ فازها. Example: true
     * @bodyParam include_board_columns boolean کپیِ ستون‌های بُرد. Example: true
     * @bodyParam include_tasks boolean کپیِ وظایف. Example: false
     * @bodyParam include_members boolean کپیِ اعضا. Example: true
     */
    public function copy(Request $request, Project $project): JsonResponse
    {
        $this->authorizeManager($project);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'include_phases' => ['nullable', 'boolean'],
            'include_board_columns' => ['nullable', 'boolean'],
            'include_tasks' => ['nullable', 'boolean'],
            'include_members' => ['nullable', 'boolean'],
        ]);

        $copy = Project::create([
            'title' => $data['title'],
            'description' => $project->description,
            'color' => $project->color,
            'type' => $project->type,
            'status' => 'active',
            'creator_id' => auth('api')->id(),
            'advanced_settings' => $project->advanced_settings,
        ]);

        // ایجادکننده عضوِ مدیرِ پروژهٔ کپی است.
        $copy->projectMembers()->create([
            'user_id' => auth('api')->id(),
            'role' => 'manager',
            'joined_at' => now(),
        ]);

        $phaseMap = [];
        if (! empty($data['include_phases'])) {
            foreach ($project->phases as $phase) {
                $newPhase = $copy->phases()->create([
                    'title' => $phase->title,
                    'color' => $phase->color,
                    'position' => $phase->position,
                ]);
                $phaseMap[$phase->id] = $newPhase->id;
            }
        }

        if (! empty($data['include_board_columns'])) {
            $board = $copy->board()->firstOrCreate([], []);
            foreach ($project->board?->columns ?? [] as $column) {
                $board->columns()->create([
                    'title' => $column->title,
                    'position' => $column->position,
                    'is_done_column' => $column->is_done_column,
                ]);
            }
        }

        if (! empty($data['include_tasks'])) {
            foreach ($project->tasks as $task) {
                $copy->tasks()->create([
                    'creator_id' => auth('api')->id(),
                    'title' => $task->title,
                    'description' => $task->description,
                    'phase_id' => $phaseMap[$task->phase_id] ?? null,
                    'weight' => $task->weight,
                    'state' => 'unassigned',
                ]);
            }
        }

        if (! empty($data['include_members'])) {
            foreach ($project->projectMembers as $member) {
                if ($member->user_id === auth('api')->id()) {
                    continue;
                }
                $copy->projectMembers()->firstOrCreate(
                    ['user_id' => $member->user_id],
                    ['role' => $member->role, 'joined_at' => now()],
                );
            }
        }

        return $this->created('پروژه کپی شد.', ['id' => $copy->id, 'title' => $copy->title]);
    }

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
