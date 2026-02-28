<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\HasAttachments;
use App\Models\Concerns\HasLabels;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «یادداشت» — جدولِ notes در پایگاه‌دادهٔ مستأجر.
 *
 * یادداشتِ شخصیِ خصوصی؛ فقط مالک می‌تواند آن را ببیند.
 *
 * روابط:
 *  - belongsTo(User)              : مالک.
 *  - hasMany(NoteChecklistItem)   : ردیف‌های چک‌لیست.
 *  - تریت‌ها: برچسب (per-user)، ضمیمه.
 */
class Note extends Model
{
    use SoftDeletes;
    use HasLabels;
    use HasAttachments;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'archived_at' => 'datetime',
            'purge_after' => 'date',
        ];
    }

    /** مالکِ یادداشت. */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /** ردیف‌های چک‌لیست. */
    public function checklistItems(): HasMany
    {
        return $this->hasMany(NoteChecklistItem::class)->orderBy('position');
    }
}
