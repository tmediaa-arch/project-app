<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * مدل «برچسب» — جدولِ labels در پایگاه‌دادهٔ مستأجر.
 *
 * تگِ رنگ + عنوان. ستونِ scope فضای‌نام را جدا می‌کند (general برای ماژول‌های
 * عمومی، و فضای‌نام‌های جداگانه برای CRM و یادداشت). برچسبِ یادداشت per-user
 * است (owner_id پر می‌شود).
 *
 * روابط:
 *  - belongsTo(User)        : مالک — فقط برای برچسب‌های یادداشت.
 *  - morphedByMany(...)     : موجودیت‌های برچسب‌خورده از طریقِ جدولِ labelables.
 */
class Label extends Model
{
    protected $guarded = [];

    /** مالکِ برچسب (فقط برچسب‌های یادداشت). */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    /** وظایفِ دارای این برچسب. */
    public function tasks(): MorphToMany
    {
        return $this->morphedByMany(Task::class, 'labelable');
    }

    /** نامه‌های دارای این برچسب. */
    public function letters(): MorphToMany
    {
        return $this->morphedByMany(Letter::class, 'labelable');
    }

    /** یادداشت‌های دارای این برچسب. */
    public function notes(): MorphToMany
    {
        return $this->morphedByMany(Note::class, 'labelable');
    }

    /** پرونده‌های مشتریِ دارای این برچسب. */
    public function customerFiles(): MorphToMany
    {
        return $this->morphedByMany(CustomerFile::class, 'labelable');
    }
}
