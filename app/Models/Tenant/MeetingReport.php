<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «گزارش صورتجلسه» — جدولِ meeting_reports در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(MeetingMinute) : صورتجلسهٔ مرتبط.
 *  - belongsTo(User)          : نویسندهٔ گزارش.
 */
class MeetingReport extends Model
{
    protected $guarded = [];

    /** صورتجلسهٔ مرتبط. */
    public function meetingMinute(): BelongsTo
    {
        return $this->belongsTo(MeetingMinute::class);
    }

    /** نویسندهٔ گزارش. */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
