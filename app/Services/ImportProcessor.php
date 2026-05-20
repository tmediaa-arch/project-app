<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant\BoardColumn;
use App\Models\Tenant\ImportJob;
use App\Models\Tenant\Project;
use App\Models\Tenant\Task;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * پردازشگرِ کارهای ورودِ داده — Trello/CSV/Excel.
 *
 * فعلاً Trello (JSON) و csv_tasks پشتیبانی می‌شوند. اجرا یا از طریقِ
 * Queueی `ProcessImportJob` انجام می‌شود یا از طریقِ کامند
 * `import:process` که برای cronِ هاست اشتراکی مناسب است.
 */
class ImportProcessor
{
    public function process(ImportJob $job): void
    {
        $job->update(['status' => 'running', 'started_at' => now()]);

        try {
            $contents = Storage::disk($job->source_disk)->get($job->source_path);
            if ($contents === null) {
                throw new \RuntimeException('فایلِ منبع پیدا نشد.');
            }

            $created = match ($job->type) {
                'trello' => $this->importTrello($job, $contents),
                'csv_tasks' => $this->importCsvTasks($job, $contents),
                default => 0,
            };

            $job->update([
                'status' => 'completed',
                'success_count' => $created,
                'finished_at' => now(),
            ]);
        } catch (\Throwable $e) {
            Log::error('Import job failed', ['id' => $job->id, 'error' => $e->getMessage()]);
            $job->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'finished_at' => now(),
            ]);
        }
    }

    /** ورودِ board از Trello (JSON export). */
    private function importTrello(ImportJob $job, string $jsonContents): int
    {
        $data = json_decode($jsonContents, true);
        if (! is_array($data)) {
            throw new \RuntimeException('فایلِ JSON معتبر نیست.');
        }

        $boardName = (string) ($data['name'] ?? 'بُردِ ترلو');
        $project = $job->target_project_id
            ? Project::find($job->target_project_id)
            : Project::create([
                'title' => $boardName,
                'description' => 'وارد شده از ترلو',
                'color' => '#3b82f6',
                'creator_id' => $job->initiated_by_user_id,
                'status' => 'active',
            ]);
        if (! $project) {
            throw new \RuntimeException('پروژهٔ مقصد یافت نشد.');
        }

        // نگاشتِ شناسهٔ Trello list به BoardColumn.
        $listMap = [];
        foreach (($data['lists'] ?? []) as $pos => $list) {
            if (! empty($list['closed'])) continue;
            $col = BoardColumn::firstOrCreate(
                ['project_id' => $project->id, 'title' => (string) $list['name']],
                ['position' => $pos, 'is_done_column' => false],
            );
            $listMap[$list['id']] = $col->id;
        }

        $count = 0;
        foreach (($data['cards'] ?? []) as $card) {
            if (! empty($card['closed'])) continue;
            $columnId = $listMap[$card['idList'] ?? null] ?? null;

            Task::create([
                'project_id' => $project->id,
                'board_column_id' => $columnId,
                'title' => (string) ($card['name'] ?? 'بدون عنوان'),
                'description' => $card['desc'] ?? null,
                'due_at' => isset($card['due']) && $card['due'] ? $card['due'] : null,
                'state' => 'unassigned',
                'creator_id' => $job->initiated_by_user_id,
            ]);
            $count++;
        }

        return $count;
    }

    /** ورودِ CSV — هر سطر یک وظیفه. ستون‌های موردِ انتظار: title,description,due_at,column. */
    private function importCsvTasks(ImportJob $job, string $csvContents): int
    {
        $lines = preg_split('/\r\n|\r|\n/', trim($csvContents)) ?: [];
        if (count($lines) < 2) return 0;

        $project = $job->target_project_id ? Project::find($job->target_project_id) : null;
        if (! $project) {
            throw new \RuntimeException('پروژهٔ مقصد برای CSV لازم است.');
        }

        $header = str_getcsv((string) array_shift($lines));
        $idx = array_flip(array_map('strtolower', $header));

        $count = 0;
        foreach ($lines as $line) {
            if (trim($line) === '') continue;
            $row = str_getcsv($line);
            $title = $row[$idx['title'] ?? $idx['name'] ?? 0] ?? null;
            if (! $title) continue;

            $columnId = null;
            $columnName = $row[$idx['column'] ?? -1] ?? null;
            if ($columnName) {
                $col = BoardColumn::firstOrCreate(
                    ['project_id' => $project->id, 'title' => (string) $columnName],
                    ['position' => 0, 'is_done_column' => false],
                );
                $columnId = $col->id;
            }

            Task::create([
                'project_id' => $project->id,
                'board_column_id' => $columnId,
                'title' => (string) $title,
                'description' => $row[$idx['description'] ?? -1] ?? null,
                'due_at' => ! empty($row[$idx['due_at'] ?? -1]) ? $row[$idx['due_at']] : null,
                'state' => 'unassigned',
                'creator_id' => $job->initiated_by_user_id,
            ]);
            $count++;
        }

        return $count;
    }
}
