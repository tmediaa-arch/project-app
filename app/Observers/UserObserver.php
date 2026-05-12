<?php

declare(strict_types=1);

namespace App\Observers;

use App\Models\Tenant\User;
use App\Services\AssistantBotService;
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
    public function __construct(
        private readonly PlanFeatureService $plans,
        private readonly AssistantBotService $bot,
    ) {}

    public function created(User $user): void
    {
        // بات‌ها در شمارندهٔ کاربرِ پلن لحاظ نمی‌شوند.
        if ($user->is_bot ?? false) {
            return;
        }
        if ($user->status === 'active') {
            $this->plans->incrementUserCount();
        }
        // گفتگوی بات با کاربرِ تازه — به‌صورتِ آرام؛ خطا نباید ساختِ کاربر را بشکند.
        try {
            $this->bot->conversationFor($user);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function updated(User $user): void
    {
        if ($user->is_bot ?? false) {
            return;
        }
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
        if ($user->is_bot ?? false) {
            return;
        }
        if ($user->status === 'active') {
            $this->plans->decrementUserCount();
        }
    }

    public function restored(User $user): void
    {
        if ($user->is_bot ?? false) {
            return;
        }
        if ($user->status === 'active') {
            $this->plans->incrementUserCount();
        }
    }
}
