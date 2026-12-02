<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\OrganizationalPositionResource;
use App\Http\Resources\UserSummaryResource;
use App\Models\Tenant\OrganizationalPosition;
use App\Models\Tenant\User;
use App\Models\Tenant\UserSubstitution;
use App\Models\Tenant\WorkspaceProfile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۳) میزکار
 *
 * اطلاعاتِ سطح‌سازمانِ میزکار: مشخصات، اعضا، سمت‌ها، انتقال مالکیت و
 * جابه‌جاییِ کاربر.
 *
 * @authenticated
 */
class WorkspaceController extends ApiController
{
    /**
     * مشخصاتِ میزکار
     *
     * @response 200 {"success":true,"message":"مشخصاتِ میزکار.","data":{"display_name":"شرکت نمونه","default_background":"bg-1","owner_id":1}}
     */
    public function show(): JsonResponse
    {
        $profile = WorkspaceProfile::first();

        return $this->ok('مشخصاتِ میزکار.', [
            'display_name' => $profile?->display_name,
            'default_background' => $profile?->default_background,
            'settings' => $profile?->settings,
            'owner_id' => $profile?->owner_user_id,
        ]);
    }

    /**
     * ویرایشِ تنظیماتِ میزکار
     *
     * نام میزکار، پس‌زمینهٔ پیش‌فرض و تنظیماتِ JSON (شاملِ سفیدبرچسب).
     * فقط مالک و مدیران (F-WS-2).
     *
     * @bodyParam display_name string نام میزکار/سازمان. Example: آژانس تجریش
     * @bodyParam default_background string پس‌زمینهٔ پیش‌فرضِ میزکار. Example: bg-2
     * @bodyParam settings object تنظیماتِ JSON — شاملِ کلیدهای سفیدبرچسب.
     *
     * @response 200 {"success":true,"message":"تنظیماتِ میزکار ذخیره شد."}
     */
    public function update(Request $request): JsonResponse
    {
        $this->authorizeManager();

        $data = $request->validate([
            'display_name' => ['sometimes', 'string', 'max:255'],
            'default_background' => ['sometimes', 'nullable', 'string', 'max:255'],
            'settings' => ['sometimes', 'nullable', 'array'],
        ]);

        $profile = WorkspaceProfile::firstOrFail();
        $profile->update($data);

        return $this->ok('تنظیماتِ میزکار ذخیره شد.', [
            'display_name' => $profile->display_name,
            'default_background' => $profile->default_background,
            'settings' => $profile->settings,
            'owner_id' => $profile->owner_user_id,
        ]);
    }

    /**
     * انتقالِ مالکیتِ میزکار
     *
     * مالکیت را به یک عضو منتقل می‌کند. مالکِ جدید باید از پیش مدیر باشد
     * (F-WS-2)؛ مالکِ فعلی به سطحِ مدیر تغییر می‌کند. فقط مالک.
     *
     * @bodyParam user_id integer required شناسهٔ مالکِ جدید. Example: 3
     *
     * @response 200 {"success":true,"message":"مالکیتِ میزکار منتقل شد."}
     * @response 422 scenario="مالکِ جدید مدیر نیست" {"success":false,"message":"مالکِ جدید باید از پیش مدیر باشد."}
     */
    public function transferOwnership(Request $request): JsonResponse
    {
        $current = auth('api')->user();
        abort_unless($current->role === 'owner', 403, 'تنها مالکِ میزکار می‌تواند مالکیت را منتقل کند.');

        $data = $request->validate(['user_id' => ['required', 'integer']]);
        $target = User::findOrFail($data['user_id']);

        if ($target->role !== 'admin') {
            return $this->fail('مالکِ جدید باید از پیش مدیر باشد.', 422);
        }

        $target->update(['role' => 'owner']);
        $current->update(['role' => 'admin']);
        WorkspaceProfile::firstOrFail()->update(['owner_user_id' => $target->id]);

        return $this->ok('مالکیتِ میزکار منتقل شد.');
    }

    /**
     * جابه‌جاییِ کاربر (جانشینی)
     *
     * ثبتِ عملیاتِ تحویلِ کار از یک کاربر به کاربرِ دیگر در حوزه‌های
     * انتخابی — وظایف/پروژه‌ها، گروه‌های گفتگو، پرونده‌های مشتری (F-WS-9).
     *
     * @bodyParam from_user_id integer required کاربرِ مبدأ. Example: 4
     * @bodyParam to_user_id integer required کاربرِ مقصد. Example: 5
     * @bodyParam scope_tasks boolean انتقالِ وظایف و پروژه‌ها. Example: true
     * @bodyParam scope_chats boolean انتقالِ گروه‌های گفتگو. Example: true
     * @bodyParam scope_customer_files boolean انتقالِ پرونده‌های مشتری. Example: false
     *
     * @response 201 {"success":true,"message":"جابه‌جاییِ کاربر ثبت شد."}
     */
    public function substitution(Request $request): JsonResponse
    {
        $this->authorizeManager();

        $data = $request->validate([
            'from_user_id' => ['required', 'integer'],
            'to_user_id' => ['required', 'integer', 'different:from_user_id'],
            'scope_tasks' => ['boolean'],
            'scope_chats' => ['boolean'],
            'scope_customer_files' => ['boolean'],
        ]);

        UserSubstitution::create([
            'from_user_id' => $data['from_user_id'],
            'to_user_id' => $data['to_user_id'],
            'scope_tasks' => $data['scope_tasks'] ?? false,
            'scope_chats' => $data['scope_chats'] ?? false,
            'scope_customer_files' => $data['scope_customer_files'] ?? false,
            'performed_by_user_id' => auth('api')->id(),
            'performed_at' => now(),
        ]);

        return $this->created('جابه‌جاییِ کاربر ثبت شد.');
    }

    /**
     * فهرستِ اعضا
     *
     * فهرستِ صفحه‌بندی‌شدهٔ کاربرانِ فعالِ میزکار همراهِ سمت و مجوزهای ریز.
     *
     * @queryParam search string جستجو بر اساس نام. Example: علی
     * @queryParam page integer شمارهٔ صفحه. Example: 1
     *
     * @response 200 {"success":true,"message":"اعضای میزکار.","data":[{"id":1,"full_name":"علی رضایی","role":"owner"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function members(Request $request): JsonResponse
    {
        $caller = auth('api')->user();

        $members = User::query()
            ->where('status', 'active')
            ->where(fn ($q) => $q->whereNull('is_bot')->orWhere('is_bot', false))
            // مهمان فقط اعضای دارای مجوزِ guest.access را می‌بیند (§۶.۶).
            ->when($caller?->role === 'guest', fn ($q) => $q
                ->whereHas('permissionGrants', fn ($pg) => $pg->where('permission_key', 'guest.access')))
            ->when($request->string('search')->isNotEmpty(), function ($query) use ($request): void {
                $term = '%' . $request->string('search') . '%';
                $query->where(fn ($q) => $q
                    ->where('first_name', 'like', $term)
                    ->orWhere('last_name', 'like', $term));
            })
            ->with(['organizationalPosition', 'permissionGrants'])
            ->orderByRaw("CASE role WHEN 'owner' THEN 1 WHEN 'admin' THEN 2 WHEN 'member' THEN 3 WHEN 'guest' THEN 4 ELSE 5 END")
            ->paginate(30);

        return $this->paginated('اعضای میزکار.', $members, UserSummaryResource::collection($members));
    }

    /**
     * فهرستِ سمت‌های سازمانی
     *
     * @response 200 {"success":true,"message":"سمت‌های سازمانی.","data":[{"id":1,"title":"مدیر فروش"}]}
     */
    public function positions(): JsonResponse
    {
        return $this->ok(
            'سمت‌های سازمانی.',
            OrganizationalPositionResource::collection(OrganizationalPosition::orderBy('title')->get()),
        );
    }

    /**
     * درخواستِ ارتقای طرحِ میزکار
     *
     * مالکِ میزکار درخواستِ ارتقا به طرحِ جدید را برای مدیر سامانه ثبت می‌کند.
     * مدیر سامانه پس از صدور فاکتور و تأییدِ پرداخت، طرح را در پنلِ خود تغییر می‌دهد.
     *
     * @bodyParam plan string required طرحِ موردِ درخواست. Example: pro
     *
     * @response 201 {"success":true,"message":"درخواستِ ارتقای طرح ثبت شد."}
     */
    public function requestUpgrade(Request $request): JsonResponse
    {
        $current = auth('api')->user();
        abort_unless($current?->role === 'owner', 403, 'تنها مالکِ میزکار می‌تواند طرح را تغییر دهد.');

        $data = $request->validate([
            'plan' => ['required', 'string', 'in:free,pro'],
        ]);

        $profile = WorkspaceProfile::firstOrFail();
        $settings = $profile->settings ?? [];
        $settings['billing'] = array_merge($settings['billing'] ?? [], [
            'pending_upgrade_plan' => $data['plan'],
            'pending_upgrade_at' => now()->toIso8601String(),
            'pending_upgrade_by' => $current->id,
        ]);
        $profile->update(['settings' => $settings]);

        return $this->created('درخواستِ ارتقای طرح ثبت شد.');
    }

    /** بررسیِ مالک/مدیر بودنِ کاربرِ جاری. */
    private function authorizeManager(): void
    {
        abort_unless(
            in_array(auth('api')->user()->role, ['owner', 'admin'], true),
            403,
            'این بخش فقط برای مالک و مدیرانِ میزکار است.',
        );
    }

    /** اطلاعاتِ پلنِ فعلی میزکار — برای نمایشِ سقفِ کاربر در فرم‌های دعوت. */
    public function plan(): JsonResponse
    {
        $svc = app(\App\Services\PlanFeatureService::class);
        return $this->ok('اطلاعاتِ پلن.', [
            'plan_name' => $svc->currentPlanName() ?? 'نامشخص',
            'user_limit' => $svc->userLimit(),
            'current_user_count' => $svc->currentUserCount(),
            'storage_quota_bytes' => $svc->storageQuotaBytes(),
            'storage_used_bytes' => $svc->currentStorageBytes(),
            'feature_flags' => $svc->featureFlags(),
        ]);
    }

    /**
     * حذفِ میزکار — فقط برای میزکارهای پلنِ رایگان (آیتم #315).
     *
     * @response 200 {"success":true,"message":"میزکار حذف شد."}
     * @response 402 scenario="پلنِ غیر-رایگان" {"success":false,"message":"حذفِ میزکار فقط در پلنِ رایگان مجاز است."}
     */
    public function delete(\Illuminate\Http\Request $request): JsonResponse
    {
        $user = auth('api')->user();
        abort_unless($user->role === 'owner', 403, 'فقط مالکِ میزکار می‌تواند آن را حذف کند.');

        $request->validate([
            'confirm' => ['required', 'string', 'in:DELETE'],
        ]);

        // پلنِ فعلی را از مرکزی بخوان
        $tenantId = tenant('id');
        $sub = \App\Models\Central\Subscription::where('tenant_id', $tenantId)
            ->where('status', 'active')
            ->with('plan')
            ->first();

        if ($sub && $sub->plan && (int) $sub->plan->tier > 1) {
            return $this->fail('حذفِ میزکار فقط در پلنِ رایگان مجاز است.', 402);
        }

        // علامت‌گذاری مستأجر برای حذف — حذفِ واقعی توسطِ admin انجام می‌شود
        \App\Models\Central\Tenant::on(config('tenancy.database.central_connection'))
            ->where('id', $tenantId)
            ->update(['status' => 'pending_deletion']);

        return $this->ok('میزکار برای حذف علامت‌گذاری شد. تا ۲۴ ساعت آینده حذف می‌شود.');
    }
}
