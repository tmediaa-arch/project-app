<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «مصوبه» — جدولِ meeting_resolutions در پایگاه‌دادهٔ مستأجر.
 *
 * هر مصوبه می‌تواند یک وظیفه برای فردِ مسئول تولید کند.
 *
 * روابط:
 *  - belongsTo(MeetingMinute) : صورتجلسهٔ مرتبط.
 *  - belongsTo(Task)          : وظیفهٔ تولیدشده از این مصوبه.
 *  - belongsTo(User)          : فردِ مسئولِ مصوبه (assignedUser).
 */
class MeetingResolution extends Model
{
    protected $guarded = [];

    /** صورتجلسهٔ مرتبط. */
    public function meetingMinute(): BelongsTo
    {
        return $this->belongsTo(MeetingMinute::class);
    }

    /** وظیفهٔ تولیدشده از این مصوبه. */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /** فردِ مسئولِ مصوبه. */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }
}
