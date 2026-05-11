<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Tenant\User;
use App\Services\PlanFeatureService;

/**
 * Observer کاربر — نگه‌داریِ شمارندهٔ تعدادِ کاربرانِ فعالِ میزکار در پایگاه‌دادهٔ مرکزی.
 *
 * شمارندهٔ `tenants.user_count` در پایگاه‌دادهٔ مرکزی به‌صورتِ denormalized
 * برای پنلِ مدیر سامانه و enforcement سقفِ پلن نگه‌داری می‌شود.
 *
 * منطق:
 *  - ساختِ کاربرِ active   → ‎+1
 *  - حذفِ نرم/غیرفعال‌سازی → ‎-1
 *  - بازیابی از حذفِ نرم   → ‎+1 (در صورتِ active بودن)
 *  - تغییرِ status         → بسته به جهتِ تغییر، ‎+1 یا ‎-1
 */
class UserObserver
{
    public function __construct(private readonly PlanFeatureService $plans) {}

    public function created(User $user): void
    {
        if ($user->status === 'active') {
            $this->plans->incrementUserCount();
        }
    }

    public function updated(User $user): void
    {
        if (! $user->wasChanged('status')) {
            return;
        }
        $original = $user->getOriginal('status');
        $current = $user->status;

        if ($original !== 'active' && $current === 'active') {
            $this->plans->incrementUserCount();
        } elseif ($original === 'active' && $current !== 'active') {
            $this->plans->decrementUserCount();
        }
    }

    public function deleted(User $user): void
    {
        if ($user->status === 'active') {
            $this->plans->decrementUserCount();
        }
    }

    public function restored(User $user): void
    {
        if ($user->status === 'active') {
            $this->plans->incrementUserCount();
        }
    }
}
