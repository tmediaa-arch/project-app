<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Central\Subscription;
use App\Services\KavenegarSmsService;
use Illuminate\Console\Command;

/**
 * یادآور انقضای اشتراک — (آیتم #304)
 *
 * هر روز اجرا می‌شود؛ اشتراک‌هایی که در ۷، ۳ یا ۱ روز آینده منقضی می‌شوند
 * را پیدا می‌کند و یک پیامک به مالکِ میزکار می‌فرستد.
 *
 * زمان‌بندی روزانه: ۸ صبح.
 */
class NotifySubscriptionExpiryCommand extends Command
{
    protected $signature = 'notify:subscription-expiry';
    protected $description = 'یادآورِ پیشاپیشِ انقضای اشتراک (۷، ۳، ۱ روز قبل).';

    public function handle(KavenegarSmsService $sms): int
    {
        $today = now()->startOfDay();
        $checkpoints = [7, 3, 1];

        $count = 0;
        foreach ($checkpoints as $days) {
            $targetDate = $today->copy()->addDays($days);
            $subs = Subscription::query()
                ->whereDate('expires_at', $targetDate->toDateString())
                ->where('status', 'active')
                ->with('tenant')
                ->get();

            foreach ($subs as $sub) {
                $tenant = $sub->tenant;
                if (! $tenant) continue;

                // پیدا کردنِ شمارهٔ موبایلِ مالک
                $ownerMobile = null;
                $tenant->run(function () use ($tenant, &$ownerMobile) {
                    $owner = \App\Models\Tenant\User::where('role', 'owner')->first();
                    $ownerMobile = $owner?->mobile;
                });
                if (! $ownerMobile) continue;

                $msg = "اشتراکِ میزکارِ «{$tenant->name}» تا {$days} روز دیگر منقضی می‌شود. لطفاً تمدید کنید.";
                if ($sms->isConfigured()) {
                    try { $sms->send($ownerMobile, $msg); $count++; }
                    catch (\Throwable) { /* ignore */ }
                } else {
                    \Log::info('Sub expiry (sms disabled)', ['tenant' => $tenant->id, 'days' => $days, 'mobile' => $ownerMobile]);
                    $count++;
                }
            }
        }

        $this->info("Reminders sent: {$count}");
        return self::SUCCESS;
    }
}
