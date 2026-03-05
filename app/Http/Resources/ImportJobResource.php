<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** خروجیِ API برای «کار ورود داده». */
class ImportJobResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'status' => $this->status,
            'target_project_id' => $this->target_project_id,
            'total_rows' => (int) $this->total_rows,
            'processed_rows' => (int) $this->processed_rows,
            'success_count' => (int) $this->success_count,
            'error_count' => (int) $this->error_count,
            'errors' => $this->errors,
            'started_at' => $this->started_at?->toIso8601String(),
            'finished_at' => $this->finished_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
