<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Central\Plan;
use App\Models\Central\Tenant;
use Illuminate\Support\Facades\Cache;

/**
 * سرویسِ ویژگی‌های میزکار (Plan Features) — لایهٔ تک‌نقطه‌ایِ خواندنِ پلن.
 *
 * این سرویس داخلِ کانتکستِ tenant فراخوانی می‌شود اما اطلاعاتِ پلن را از
 * پایگاه‌دادهٔ مرکزی (landlord) می‌خواند. نتیجه برای ۶۰ ثانیه کش می‌شود تا
 * بارِ کوئریِ متقاطعِ دیتابیس کاهش یابد.
 *
 * کاربردها:
 *  - بررسیِ feature_flags برای دروازه‌بندیِ ماژول‌ها (گانت، دبیرخانه، …)
 *  - استعلامِ سقفِ کاربر و سهمیهٔ ذخیره‌سازی برای enforcement
 *  - دسترسی به مصرفِ فعلی از روی شمارنده‌های denormalized در tenants
 */
class PlanFeatureService
{
    private const CACHE_TTL = 60;

    /** آیا میزکارِ جاری به یک ویژگیِ مشخص دسترسی دارد؟ */
    public function hasFeature(string $key): bool
    {
        $plan = $this->currentPlan();

        return $plan?->hasFeature($key) ?? false;
    }

    /** نقشهٔ همهٔ ویژگی‌های پلنِ فعالِ میزکارِ جاری. */
    public function featureFlags(): array
    {
        return (array) ($this->currentPlan()?->feature_flags ?? []);
    }

    /** نامِ پلنِ فعالِ میزکارِ جاری (برای پیامِ خطا). */
    public function currentPlanName(): ?string
    {
        return $this->currentPlan()?->name;
    }

    /** سقفِ کاربرِ پلنِ فعال (۰ یعنی پلنی تخصیص نیافته). */
    public function userLimit(): int
    {
        return $this->currentPlan()?->user_limit ?? 0;
    }

    /** سهمیهٔ ذخیره‌سازی پلن (بایت). */
    public function storageQuotaBytes(): int
    {
        return $this->currentPlan()?->storage_quota_bytes ?? 0;
    }

    /** تعداد کاربرِ فعلیِ میزکار از روی شمارندهٔ denormalized در tenants. */
    public function currentUserCount(): int
    {
        return (int) ($this->currentTenant()?->user_count ?? 0);
    }

    /** میزانِ ذخیره‌سازیِ مصرف‌شده (بایت) — denormalized در tenants. */
    public function currentStorageBytes(): int
    {
        return (int) ($this->currentTenant()?->storage_used_bytes ?? 0);
    }

    /** آیا با افزودنِ یک کاربر، از سقف عبور نمی‌کند؟ */
    public function canAddUser(int $count = 1): bool
    {
        $limit = $this->userLimit();
        if ($limit === 0) {
            return false;
        }

        return ($this->currentUserCount() + $count) <= $limit;
    }

    /** آیا با افزودنِ این بایت، از سهمیهٔ ذخیره‌سازی عبور نمی‌کند؟ */
    public function canAddBytes(int $bytes): bool
    {
        $quota = $this->storageQuotaBytes();
        if ($quota === 0) {
            return false;
        }

        return ($this->currentStorageBytes() + $bytes) <= $quota;
    }

    /** افزایشِ شمارندهٔ مصرفِ ذخیره‌سازی (پس از آپلودِ موفق). */
    public function incrementStorage(int $bytes): void
    {
        $tenant = $this->currentTenant();
        if (! $tenant) {
            return;
        }
        $tenant->increment('storage_used_bytes', $bytes);
        $this->forget();
    }

    /** کاهشِ شمارندهٔ مصرفِ ذخیره‌سازی (پس از حذفِ فایل). */
    public function decrementStorage(int $bytes): void
    {
        $tenant = $this->currentTenant();
        if (! $tenant) {
            return;
        }
        $tenant->decrement('storage_used_bytes', min($bytes, (int) $tenant->storage_used_bytes));
        $this->forget();
    }

    /** افزایشِ شمارندهٔ کاربر (پس از افزودنِ عضوِ فعال). */
    public function incrementUserCount(int $count = 1): void
    {
        $tenant = $this->currentTenant();
        if (! $tenant) {
            return;
        }
        $tenant->increment('user_count', $count);
        $this->forget();
    }

    /** کاهشِ شمارندهٔ کاربر (پس از حذف/تعلیقِ عضو). */
    public function decrementUserCount(int $count = 1): void
    {
        $tenant = $this->currentTenant();
        if (! $tenant) {
            return;
        }
        $tenant->decrement('user_count', min($count, (int) $tenant->user_count));
        $this->forget();
    }

    /** پاک‌کردنِ کشِ پلن — پس از تغییرِ پلن یا شمارنده‌ها. */
    public function forget(): void
    {
        $tenant = $this->currentTenant();
        if (! $tenant) {
            return;
        }
        Cache::store('array')->forget("plan_for_tenant_{$tenant->id}");
    }

    /** میزکارِ جاری از زمینهٔ Stancl. */
    private function currentTenant(): ?Tenant
    {
        $tenant = tenant();
        if (! $tenant instanceof Tenant) {
            return null;
        }

        return $tenant;
    }

    /** پلنِ فعالِ میزکارِ جاری — کش‌شده برای جلوگیری از کوئری‌های مکرر. */
    private function currentPlan(): ?Plan
    {
        $tenant = $this->currentTenant();
        if (! $tenant) {
            return null;
        }

        return Cache::store('array')->remember(
            "plan_for_tenant_{$tenant->id}",
            self::CACHE_TTL,
            fn () => $tenant->plan,
        );
    }
}
