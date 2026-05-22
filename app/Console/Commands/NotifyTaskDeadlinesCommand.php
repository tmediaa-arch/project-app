<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Central\Tenant;
use App\Models\Tenant\Task;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * یادآور سررسیدِ وظایف (آیتم #304):
 *  - وظایفی که فردا سررسید دارند → اطلاع به انجام‌دهندگان
 *  - وظایفی که از سررسیدشان گذشته → اطلاع به ایجادکننده
 *
 * زمان‌بندی روزانه — ۸ صبح.
 *
 * این کامند برای ساده‌نگه‌داشتن، notification داخل DB می‌نویسد. اگر در
 * آینده mail channel فعال شد، می‌توان به Notification class مهاجرت داد.
 */
class NotifyTaskDeadlinesCommand extends Command
{
    protected $signature = 'notify:task-deadlines';
    protected $description = 'یادآوریِ وظایفِ فردا/گذشته به انجام‌دهندگان و ایجادکنندگان.';

    public function handle(): int
    {
        $total = 0;
        foreach (Tenant::query()->where('status', 'active')->get() as $tenant) {
            $tenant->run(function () use ($tenant, &$total) {
                // فردا
                $tomorrow = now()->addDay()->startOfDay();
                $dueTomorrow = Task::query()
                    ->whereIn('state', ['active', 'paused'])
                    ->whereBetween('due_at', [$tomorrow, $tomorrow->copy()->endOfDay()])
                    ->with('assignees:id')
                    ->get();

                foreach ($dueTomorrow as $t) {
                    foreach ($t->assignees as $a) {
                        $this->insertNotification($a->id, $t, 'فردا سررسید: ' . $t->title);
                        $total++;
                    }
                }

                // گذشته (دیروز که هنوز تکمیل نشده)
                $yesterday = now()->subDay()->startOfDay();
                $overdue = Task::query()
                    ->whereIn('state', ['active', 'paused', 'awaiting_approval'])
                    ->whereBetween('due_at', [$yesterday, $yesterday->copy()->endOfDay()])
                    ->whereNotNull('creator_id')
                    ->get();

                foreach ($overdue as $t) {
                    $this->insertNotification($t->creator_id, $t, 'وظیفه از سررسید گذشت: ' . $t->title);
                    $total++;
                }

                $this->info("Tenant {$tenant->id}: {$dueTomorrow->count()} due tomorrow, {$overdue->count()} overdue");
            });
        }

        $this->info("Total deadline alerts: {$total}");
        return self::SUCCESS;
    }

    private function insertNotification(int $userId, Task $task, string $message): void
    {
        DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'App\\Notifications\\TaskDeadlineAlert',
            'notifiable_type' => \App\Models\Tenant\User::class,
            'notifiable_id' => $userId,
            'data' => json_encode([
                'task_id' => $task->id,
                'title' => $task->title,
                'message' => $message,
                'due_at' => $task->due_at?->toIso8601String(),
            ], JSON_UNESCAPED_UNICODE),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
