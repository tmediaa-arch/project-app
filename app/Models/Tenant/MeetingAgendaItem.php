<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «بند دستور جلسه» — جدولِ meeting_agenda_items در پایگاه‌دادهٔ مستأجر.
 *
 * رابطه:
 *  - belongsTo(MeetingMinute) : صورتجلسهٔ مرتبط.
 */
class MeetingAgendaItem extends Model
{
    protected $guarded = [];

    /** صورتجلسهٔ مرتبط. */
    public function meetingMinute(): BelongsTo
    {
        return $this->belongsTo(MeetingMinute::class);
    }
}
