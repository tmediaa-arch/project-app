<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل «گزینهٔ نظرسنجی» — جدولِ poll_options در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(PollQuestion) : سؤالِ مرتبط.
 *  - hasMany(PollVote)       : آرای این گزینه.
 */
class PollOption extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
        ];
    }

    /** سؤالِ مرتبط. */
    public function question(): BelongsTo
    {
        return $this->belongsTo(PollQuestion::class, 'poll_question_id');
    }

    /** آرای این گزینه. */
    public function votes(): HasMany
    {
        return $this->hasMany(PollVote::class);
    }
}
