<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «گانت‌چارت» — جدولِ gantt_charts در پایگاه‌دادهٔ مستأجر.
 *
 * تنظیماتِ نمای خط زمانیِ هر پروژه.
 *
 * رابطه:
 *  - belongsTo(Project) : پروژهٔ مالکِ گانت (یک‌به‌یک).
 */
class GanttChart extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
        ];
    }

    /** پروژهٔ مالکِ گانت. */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
