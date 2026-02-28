<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\HasActivityLogs;
use App\Models\Concerns\HasAttachments;
use App\Models\Concerns\HasLabels;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «صورتجلسه» — جدولِ meeting_minutes در پایگاه‌دادهٔ مستأجر.
 *
 * سندِ رسمیِ جلسه (ساده یا پیشرفته با گردش‌کارِ امضادار).
 *
 * روابط:
 *  - belongsTo(Project)            : پروژهٔ میزبان.
 *  - belongsTo(CustomerFile)       : پروندهٔ مشتریِ میزبان.
 *  - belongsTo(User)               : سازنده.
 *  - hasMany(MeetingAgendaItem)    : دستورِ جلسه.
 *  - hasMany(MeetingResolution)    : مصوبه‌ها.
 *  - hasMany(MeetingParticipant)   : شرکت‌کنندگان (با حضوروغیاب و امضا).
 *  - hasMany(MeetingReport)        : گزارش‌ها.
 *  - تریت‌ها: برچسب، ضمیمه، لاگ فعالیت (سابقهٔ ویرایش).
 */
class MeetingMinute extends Model
{
    use SoftDeletes;
    use HasLabels;
    use HasAttachments;
    use HasActivityLogs;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'held_at' => 'datetime',
            'reminder_interval_minutes' => 'integer',
            'is_template' => 'boolean',
            'sms_invites_enabled' => 'boolean',
        ];
    }

    /** پروژهٔ میزبان. */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** پروندهٔ مشتریِ میزبان. */
    public function customerFile(): BelongsTo
    {
        return $this->belongsTo(CustomerFile::class);
    }

    /** سازندهٔ صورتجلسه. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /** بندهای دستورِ جلسه. */
    public function agendaItems(): HasMany
    {
        return $this->hasMany(MeetingAgendaItem::class)->orderBy('position');
    }

    /** مصوبه‌ها. */
    public function resolutions(): HasMany
    {
        return $this->hasMany(MeetingResolution::class)->orderBy('position');
    }

    /** شرکت‌کنندگان (داخلی و خارجی). */
    public function participants(): HasMany
    {
        return $this->hasMany(MeetingParticipant::class);
    }

    /** گزارش‌های جلسه. */
    public function reports(): HasMany
    {
        return $this->hasMany(MeetingReport::class);
    }
}
