<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «رأی» — جدولِ واسطِ poll_votes در پایگاه‌دادهٔ مستأجر.
 *
 * واسطِ گزینه ↔ کاربر. این جدول timestamps استاندارد ندارد.
 *
 * روابط:
 *  - belongsTo(PollOption)   : گزینهٔ انتخاب‌شده.
 *  - belongsTo(PollQuestion) : سؤالِ مرتبط.
 *  - belongsTo(User)         : رأی‌دهنده.
 */
class PollVote extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'voted_at' => 'datetime',
        ];
    }

    /** گزینهٔ انتخاب‌شده. */
    public function option(): BelongsTo
    {
        return $this->belongsTo(PollOption::class, 'poll_option_id');
    }

    /** سؤالِ مرتبط. */
    public function question(): BelongsTo
    {
        return $this->belongsTo(PollQuestion::class, 'poll_question_id');
    }

    /** رأی‌دهنده. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
