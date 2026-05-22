<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Central\Tenant;
use App\Models\Tenant\User;
use App\Services\KavenegarSmsService;
use Illuminate\Console\Command;

/**
 * اطلاع‌رسانیِ روزِ تولد همکاران — (آیتم #8)
 *
 * هر روز اجرا می‌شود؛ کاربرانی که امروز تولدشان است را پیدا می‌کند و یک
 * notification به همهٔ همکارانِ همان میزکار می‌فرستد.
 *
 * زمان‌بندی: روزانه ساعت 9 صبح در `app/Console/Kernel.php`
 *   $schedule->command('notify:birthdays')->dailyAt('09:00');
 */
class NotifyBirthdaysCommand extends Command
{
    protected $signature = 'notify:birthdays';
    protected $description = 'اطلاع‌رسانیِ روزِ تولدِ همکاران در همهٔ میزکارها.';

    public function handle(): int
    {
        $today = now('Asia/Tehran');
        $month = (int) $today->month;
        $day = (int) $today->day;

        $tenants = Tenant::query()->where('status', 'active')->get();
        $total = 0;

        foreach ($tenants as $tenant) {
            $tenant->run(function () use ($month, $day, &$total) {
                $celebrants = User::whereNotNull('birthday')
                    ->whereMonth('birthday', $month)
                    ->whereDay('birthday', $day)
                    ->where('status', 'active')
                    ->get();

                if ($celebrants->isEmpty()) return;

                $allActiveIds = User::where('status', 'active')
                    ->where(fn ($q) => $q->whereNull('is_bot')->orWhere('is_bot', false))
                    ->pluck('id');

                foreach ($celebrants as $celebrant) {
                    $message = "امروز تولدِ {$celebrant->first_name} {$celebrant->last_name} است. تبریک بگوییم 🎂";

                    foreach ($allActiveIds as $uid) {
                        if ($uid === $celebrant->id) continue;
                        \DB::table('notifications')->insert([
                            'id' => (string) \Illuminate\Support\Str::uuid(),
                            'type' => 'App\\Notifications\\BirthdayReminder',
                            'notifiable_type' => User::class,
                            'notifiable_id' => $uid,
                            'data' => json_encode(['celebrant_id' => $celebrant->id, 'message' => $message], JSON_UNESCAPED_UNICODE),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                        $total++;
                    }
                }

                $this->info("Tenant {$tenant->id}: {$celebrants->count()} celebrants");
            });
        }

        $this->info("Total notifications dispatched: {$total}");

        return self::SUCCESS;
    }
}
