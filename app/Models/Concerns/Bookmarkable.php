<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Tenant\Bookmark;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * تریتِ «نشان‌پذیری».
 *
 * اتصالِ چندریختیِ نشان‌شده‌ها (Bookmark) به مدل (وظیفه، نامه، پیام).
 */
trait Bookmarkable
{
    /** نشان‌های ثبت‌شده روی این موجودیت. */
    public function bookmarks(): MorphMany
    {
        return $this->morphMany(Bookmark::class, 'bookmarkable');
    }
}
