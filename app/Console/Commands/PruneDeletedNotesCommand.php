<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Central\Tenant;
use App\Models\Tenant\Note;
use Illuminate\Console\Command;

/**
 * حذفِ دائمیِ یادداشت‌های حذف‌شده پس از ۳۰ روز (آیتم #24).
 *
 * زمان‌بندی روزانه — soft-deleted نوت‌هایی که `deleted_at` بیشتر از ۳۰
 * روز قبل است، forceDelete می‌شوند.
 */
class PruneDeletedNotesCommand extends Command
{
    protected $signature = 'notes:prune {--days=30}';
    protected $description = 'حذفِ دائمیِ یادداشت‌های حذف‌شدهٔ قدیمی‌تر از N روز.';

    public function handle(): int
    {
        $days = (int) $this->option('days');
        $cutoff = now()->subDays($days);
        $total = 0;

        foreach (Tenant::query()->where('status', 'active')->get() as $tenant) {
            $tenant->run(function () use ($cutoff, $tenant, &$total) {
                $count = Note::onlyTrashed()->where('deleted_at', '<', $cutoff)->forceDelete();
                if ($count) {
                    $this->info("Tenant {$tenant->id}: pruned {$count} notes");
                    $total += $count;
                }
            });
        }

        $this->info("Total pruned: {$total}");
        return self::SUCCESS;
    }
}
