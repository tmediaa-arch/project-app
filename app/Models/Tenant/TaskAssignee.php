<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «انجام‌دهندهٔ وظیفه» — جدولِ واسطِ task_assignees در پایگاه‌دادهٔ مستأجر.
 *
 * واسطِ کاربر ↔ وظیفه؛ role تعیین می‌کند انجام‌دهنده است یا تأییدکننده.
 *
 * روابط:
 *  - belongsTo(Task) : وظیفهٔ مرتبط.
 *  - belongsTo(User) : کاربرِ مرتبط.
 */
class TaskAssignee extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
            'assigned_at' => 'datetime',
        ];
    }

    /** وظیفهٔ مرتبط. */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /** کاربرِ مرتبط. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
