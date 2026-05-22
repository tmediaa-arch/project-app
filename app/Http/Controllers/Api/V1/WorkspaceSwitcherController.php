<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Central\Tenant;
use App\Models\Central\UserWorkspaceMembership;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * تعویضِ میزکار — (آیتم #1)
 *
 * - GET /workspaces/mine : لیستِ میزکارهای کاربرِ جاری (بر اساس موبایل)
 * - POST /workspaces/switch : بازگرداندنِ JWT تازه برای میزکارِ انتخاب‌شده
 *
 * توجه: این endpointها در central حساب می‌شوند اما در روتِ tenant نیز
 * قابلِ دسترس هستند. کلیدِ همتاسازی شمارهٔ موبایل است.
 *
 * @authenticated
 */
class WorkspaceSwitcherController extends ApiController
{
    /** فهرستِ میزکارهای کاربرِ جاری بر اساسِ شمارهٔ موبایل. */
    public function mine(): JsonResponse
    {
        $user = auth('api')->user();
        $memberships = UserWorkspaceMembership::query()
            ->where('mobile', $user->mobile)
            ->with('tenant:id,name,slug,status')
            ->orderByDesc('last_accessed_at')
            ->get();

        $rows = $memberships->map(fn ($m) => [
            'tenant_id' => $m->tenant_id,
            'tenant_name' => $m->tenant?->name,
            'tenant_slug' => $m->tenant?->slug,
            'role' => $m->role,
            'display_name' => $m->display_name,
            'last_accessed_at' => $m->last_accessed_at?->toIso8601String(),
            'is_current' => $m->tenant_id === tenant('id'),
        ])->filter(fn ($r) => $r['tenant_name'] !== null)->values();

        return $this->ok('میزکارهای شما.', $rows);
    }

    /**
     * تعویضِ به میزکارِ دیگر — یک URL باز می‌گرداند که کاربر به آن منتقل می‌شود.
     * JWT جدا برای هر میزکار صادر می‌شود (در آن دامنه login مجدد می‌شود).
     */
    public function switch(Request $request): JsonResponse
    {
        $data = $request->validate(['tenant_id' => ['required', 'string']]);
        $user = auth('api')->user();

        $membership = UserWorkspaceMembership::query()
            ->where('mobile', $user->mobile)
            ->where('tenant_id', $data['tenant_id'])
            ->with('tenant.domains')
            ->firstOrFail();

        $membership->update(['last_accessed_at' => now()]);

        $primaryDomain = $membership->tenant?->domains->first()?->domain;
        if (! $primaryDomain) {
            return $this->fail('دامنهٔ این میزکار پیدا نشد.', 404);
        }

        return $this->ok('در حالِ انتقال به میزکارِ دیگر.', [
            'redirect_url' => 'https://' . $primaryDomain . '/login',
            'tenant_name' => $membership->tenant?->name,
        ]);
    }
}
