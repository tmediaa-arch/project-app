<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل «جلسهٔ آنلاین» — جدولِ online_meetings در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(Conversation) : گفتگوی مبدأ.
 *  - belongsTo(Project)      : پروژهٔ مبدأ.
 *  - belongsTo(User)         : آغازکننده (starter).
 *  - hasMany(OnlineMeetingParticipant) / belongsToMany(User) : شرکت‌کنندگان.
 */
class OnlineMeeting extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    /** گفتگوی مبدأ. */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /** پروژهٔ مبدأ. */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** آغازکنندهٔ جلسه. */
    public function starter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'starter_id');
    }

    /** ردیف‌های شرکت‌کننده. */
    public function meetingParticipants(): HasMany
    {
        return $this->hasMany(OnlineMeetingParticipant::class);
    }

    /** کاربرانِ شرکت‌کننده. */
    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'online_meeting_participants')
            ->withPivot(['joined_at', 'left_at'])
            ->withTimestamps();
    }
}
