<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\Central\Tenant;
use App\Models\Tenant\ImportJob;
use App\Services\ImportProcessor;
use Illuminate\Console\Command;

/**
 * کامندِ cron برای پردازشِ ImportJobهای در انتظار.
 *
 * هاستِ اشتراکیِ بدون supervisord می‌تواند هر ۵ دقیقه این کامند را اجرا
 * کند تا کارهای ورودِ داده پردازش شوند.
 *
 * Usage:
 *   php artisan import:process [--tenant=<id>]
 */
class ProcessImportsCommand extends Command
{
    protected $signature = 'import:process {--tenant= : فقط یک مستأجر خاص}';
    protected $description = 'پردازشِ همهٔ ImportJobهای در انتظار، در همهٔ مستأجرها.';

    public function handle(ImportProcessor $processor): int
    {
        $only = $this->option('tenant');
        $tenants = Tenant::query()
            ->when($only, fn ($q) => $q->where('id', $only))
            ->where('status', 'active')
            ->get();

        foreach ($tenants as $tenant) {
            $tenant->run(function () use ($processor, $tenant): void {
                $pending = ImportJob::where('status', 'pending')->get();
                foreach ($pending as $job) {
                    $this->info("Tenant {$tenant->id} → job #{$job->id} ({$job->type})");
                    $processor->process($job);
                }
            });
        }

        return self::SUCCESS;
    }
}
