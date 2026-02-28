<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «ردیف چک‌لیست یادداشت» — جدولِ note_checklist_items.
 *
 * رابطه:
 *  - belongsTo(Note) : یادداشتِ مرتبط.
 */
class NoteChecklistItem extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_done' => 'boolean',
        ];
    }

    /** یادداشتِ مرتبط. */
    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class);
    }
}
