<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Models\Tenant\ImportJob;
use App\Services\ImportProcessor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * کارِ پس‌زمینه‌ای برای پردازشِ ImportJob.
 *
 * توسطِ supervisord/queue:work یا کامندِ `import:process` اجرا می‌شود.
 */
class ProcessImportJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 300;
    public int $tries = 1;

    public function __construct(public readonly int $importJobId) {}

    public function handle(ImportProcessor $processor): void
    {
        $job = ImportJob::find($this->importJobId);
        if ($job === null || $job->status !== 'pending') return;
        $processor->process($job);
    }
}
