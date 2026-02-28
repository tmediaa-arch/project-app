<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «ردیف چک‌لیست» — جدولِ checklist_items در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(Task) : وظیفهٔ مرتبط.
 *  - belongsTo(User) : تیک‌زنندهٔ ردیف (completedBy).
 */
class ChecklistItem extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_done' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /** وظیفهٔ مرتبط. */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /** تیک‌زنندهٔ ردیف. */
    public function completedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by_user_id');
    }
}
