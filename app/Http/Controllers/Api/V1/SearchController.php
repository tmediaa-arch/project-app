<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Tenant\CustomerFile;
use App\Models\Tenant\Letter;
use App\Models\Tenant\Note;
use App\Models\Tenant\Project;
use App\Models\Tenant\Task;
use App\Models\Tenant\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۲۱) جستجوی سراسری
 *
 * F-DASH-6 — جستجوی سراسری در سراسر میزکار با محدودیتِ رؤیت‌پذیریِ موجودیت‌ها.
 *
 * فقط نتایجی برمی‌گرداند که کاربرِ جاری اجازهٔ مشاهدهٔ آن‌ها را دارد:
 *   - وظایف: فقط پروژه‌های عضوش
 *   - پروژه‌ها: فقط عضوش
 *   - نامه‌ها: فرستنده یا گیرنده
 *   - یادداشت‌ها: فقط مالک
 *   - پرونده‌های مشتری: فقط عضوش
 *
 * @authenticated
 */
class SearchController extends ApiController
{
    /**
     * جستجوی سراسری
     *
     * @queryParam q string required عبارتِ جستجو. Example: طراحی
     * @queryParam limit integer سقفِ هر دسته (پیش‌فرض ۵). Example: 5
     *
     * @response 200 {"success":true,"message":"نتایج جستجو.","data":{"tasks":[{"id":1,"title":"طراحی"}],"projects":[],"letters":[],"notes":[],"customer_files":[],"users":[]}}
     */
    public function index(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        $limit = max(1, min(20, (int) $request->query('limit', 5)));

        if (mb_strlen($q) < 2) {
            return $this->ok('عبارت جستجو خیلی کوتاه است.', $this->emptyResult());
        }

        $like = '%' . $q . '%';
        $user = auth('api')->user();
        $userId = $user->id;
        $projectIds = $user->projects()->pluck('projects.id');

        // وظایف — درونِ پروژه‌های عضوش
        $tasks = Task::query()
            ->whereIn('project_id', $projectIds)
            ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like))
            ->with('project:id,title,color')
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (Task $t) => [
                'id' => $t->id,
                'title' => $t->title,
                'snippet' => mb_substr((string) ($t->description ?? ''), 0, 120),
                'project' => $t->project ? ['id' => $t->project->id, 'title' => $t->project->title, 'color' => $t->project->color] : null,
                'url' => "/tasks?open={$t->id}",
            ]);

        // پروژه‌ها — فقط عضوش
        $projects = Project::query()
            ->whereIn('id', $projectIds)
            ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('description', 'like', $like))
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (Project $p) => [
                'id' => $p->id,
                'title' => $p->title,
                'color' => $p->color,
                'url' => "/projects/{$p->id}",
            ]);

        // نامه‌ها — فرستنده، گیرنده یا پاراف
        $letters = Letter::query()
            ->where(function ($q1) use ($userId): void {
                $q1->where('author_id', $userId)
                    ->orWhereHas('recipients', fn ($r) => $r->where('user_id', $userId));
            })
            ->where(fn ($w) => $w->where('subject', 'like', $like)->orWhere('body', 'like', $like))
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (Letter $l) => [
                'id' => $l->id,
                'title' => $l->subject,
                'snippet' => mb_substr(strip_tags((string) ($l->body ?? '')), 0, 120),
                'url' => "/letters?open={$l->id}",
            ]);

        // یادداشت‌ها — فقط مالک
        $notes = Note::query()
            ->where('owner_id', $userId)
            ->where(fn ($w) => $w->where('title', 'like', $like)->orWhere('body', 'like', $like))
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (Note $n) => [
                'id' => $n->id,
                'title' => $n->title,
                'snippet' => mb_substr((string) ($n->body ?? ''), 0, 120),
                'url' => "/notes?open={$n->id}",
            ]);

        // پروندهٔ مشتری — فقط عضوش
        $customerFiles = CustomerFile::query()
            ->whereHas('members', fn ($m) => $m->where('users.id', $userId))
            ->where('title', 'like', $like)
            ->latest()
            ->limit($limit)
            ->get()
            ->map(fn (CustomerFile $c) => [
                'id' => $c->id,
                'title' => $c->title,
                'url' => "/crm?open={$c->id}",
            ]);

        // اعضای میزکار
        $users = User::query()
            ->where('status', 'active')
            ->where(function ($w) use ($like): void {
                $w->where('first_name', 'like', $like)
                    ->orWhere('last_name', 'like', $like)
                    ->orWhere('mobile', 'like', $like);
            })
            ->limit($limit)
            ->get(['id', 'first_name', 'last_name', 'mobile'])
            ->map(fn (User $u) => [
                'id' => $u->id,
                'title' => trim(($u->first_name ?? '') . ' ' . ($u->last_name ?? '')),
                'snippet' => $u->mobile,
                'url' => "/profile/{$u->id}",
            ]);

        return $this->ok('نتایج جستجو.', [
            'q' => $q,
            'tasks' => $tasks,
            'projects' => $projects,
            'letters' => $letters,
            'notes' => $notes,
            'customer_files' => $customerFiles,
            'users' => $users,
        ]);
    }

    /** @return array<string, array<int, mixed>> */
    private function emptyResult(): array
    {
        return [
            'tasks' => [],
            'projects' => [],
            'letters' => [],
            'notes' => [],
            'customer_files' => [],
            'users' => [],
        ];
    }
}
