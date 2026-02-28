<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «شرکت‌کنندهٔ صورتجلسه» — جدولِ واسطِ meeting_participants.
 *
 * شرکت‌کنندهٔ داخلی (user_id) یا خارجی (external_name/external_phone).
 * حضوروغیاب (attendance_status) و امضا (signed_at) یکجا در همین مدل‌اند.
 *
 * روابط:
 *  - belongsTo(MeetingMinute) : صورتجلسهٔ مرتبط.
 *  - belongsTo(User)          : کاربرِ داخلی (برای شرکت‌کنندهٔ خارجی خالی است).
 */
class MeetingParticipant extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'signed_at' => 'datetime',
            'invited_at' => 'datetime',
        ];
    }

    /** صورتجلسهٔ مرتبط. */
    public function meetingMinute(): BelongsTo
    {
        return $this->belongsTo(MeetingMinute::class);
    }

    /** کاربرِ داخلی. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
