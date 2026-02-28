<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «گیرندهٔ نامه» — جدولِ واسطِ letter_recipients در پایگاه‌دادهٔ مستأجر.
 *
 * واسطِ کاربر ↔ نامه؛ kind گیرندهٔ اصلی/رونوشت و read_at رسیدِ خواندن است.
 *
 * روابط:
 *  - belongsTo(Letter) : نامهٔ مرتبط.
 *  - belongsTo(User)   : کاربرِ گیرنده.
 */
class LetterRecipient extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /** نامهٔ مرتبط. */
    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    /** کاربرِ گیرنده. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
