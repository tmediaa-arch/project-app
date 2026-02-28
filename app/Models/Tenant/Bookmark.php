<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * مدل «نشان‌شده» — جدولِ bookmarks در پایگاه‌دادهٔ مستأجر.
 *
 * واسطِ چندریختیِ کاربر ↔ هر موجودیت (وظیفه/نامه/پیام). فقط created_at دارد.
 *
 * روابط:
 *  - belongsTo(User)        : کاربرِ صاحبِ نشان.
 *  - morphTo(bookmarkable)  : موجودیتِ نشان‌شده (چندریختی).
 */
class Bookmark extends Model
{
    /** فقط ستونِ created_at دارد. */
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /** کاربرِ صاحبِ نشان. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** موجودیتِ نشان‌شده (چندریختی). */
    public function bookmarkable(): MorphTo
    {
        return $this->morphTo();
    }
}
