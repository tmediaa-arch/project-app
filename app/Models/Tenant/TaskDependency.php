<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «وابستگی وظیفه» — جدولِ واسطِ خودارجاعِ task_dependencies.
 *
 * گرافِ جهت‌دارِ پیش‌نیاز ← وابسته. is_valid مشتق است: هم‌پوشانیِ بازهٔ
 * زمانی وابستگی را نامعتبر (پیکانِ قرمز) می‌کند.
 *
 * روابط:
 *  - belongsTo(Task) : وظیفهٔ پیش‌نیاز (predecessor) و وظیفهٔ وابسته (dependent).
 */
class TaskDependency extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_valid' => 'boolean',
        ];
    }

    /** وظیفهٔ پیش‌نیاز. */
    public function predecessor(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'predecessor_task_id');
    }

    /** وظیفهٔ وابسته. */
    public function dependent(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'dependent_task_id');
    }
}
