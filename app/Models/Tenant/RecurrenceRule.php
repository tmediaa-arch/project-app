<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «قاعدهٔ تکرار» — جدولِ recurrence_rules در پایگاه‌دادهٔ مستأجر.
 *
 * الگوی تکرارِ یک وظیفه. نمونهٔ بعدی فقط هنگامِ تکمیلِ نمونهٔ جاری ساخته می‌شود.
 *
 * رابطه:
 *  - belongsTo(Task) : وظیفهٔ مرتبط (یک‌به‌یک).
 */
class RecurrenceRule extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'interval' => 'integer',
            'custom_config' => 'array',
            'end_count' => 'integer',
            'end_date' => 'date',
            'occurrences_created' => 'integer',
            'cancelled_at' => 'datetime',
        ];
    }

    /** وظیفهٔ مرتبط. */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}
