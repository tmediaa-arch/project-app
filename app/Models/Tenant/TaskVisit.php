<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «بازدید وظیفه» — جدولِ واسطِ task_visits در پایگاه‌دادهٔ مستأجر.
 *
 * ردیابیِ اینکه چه کسی و چه زمانی وظیفه را دیده است.
 *
 * روابط:
 *  - belongsTo(Task) : وظیفهٔ مرتبط.
 *  - belongsTo(User) : بازدیدکننده.
 */
class TaskVisit extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'first_visited_at' => 'datetime',
            'last_visited_at' => 'datetime',
            'visit_count' => 'integer',
        ];
    }

    /** وظیفهٔ مرتبط. */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /** بازدیدکننده. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
