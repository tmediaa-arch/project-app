<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل «نظرسنجی» — جدولِ polls در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(Conversation) : گفتگوی میزبان.
 *  - belongsTo(User)         : سازنده.
 *  - hasMany(PollQuestion)   : سؤال‌ها.
 */
class Poll extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_template' => 'boolean',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    /** گفتگوی میزبان. */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /** سازندهٔ نظرسنجی. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /** سؤال‌های نظرسنجی. */
    public function questions(): HasMany
    {
        return $this->hasMany(PollQuestion::class)->orderBy('position');
    }
}
