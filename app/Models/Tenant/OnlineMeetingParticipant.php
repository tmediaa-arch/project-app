<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «شرکت‌کنندهٔ جلسهٔ آنلاین» — جدولِ واسطِ online_meeting_participants.
 *
 * روابط:
 *  - belongsTo(OnlineMeeting) : جلسهٔ مرتبط.
 *  - belongsTo(User)          : کاربرِ شرکت‌کننده.
 */
class OnlineMeetingParticipant extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
            'left_at' => 'datetime',
        ];
    }

    /** جلسهٔ مرتبط. */
    public function onlineMeeting(): BelongsTo
    {
        return $this->belongsTo(OnlineMeeting::class);
    }

    /** کاربرِ شرکت‌کننده. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
