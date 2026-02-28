<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل «سؤال نظرسنجی» — جدولِ poll_questions در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(Poll)       : نظرسنجیِ مرتبط.
 *  - hasMany(PollOption)   : گزینه‌ها.
 *  - hasMany(PollVote)     : آرای ثبت‌شده روی این سؤال.
 */
class PollQuestion extends Model
{
    protected $guarded = [];

    /** نظرسنجیِ مرتبط. */
    public function poll(): BelongsTo
    {
        return $this->belongsTo(Poll::class);
    }

    /** گزینه‌های این سؤال. */
    public function options(): HasMany
    {
        return $this->hasMany(PollOption::class)->orderBy('position');
    }

    /** آرای ثبت‌شده روی این سؤال. */
    public function votes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }
}
