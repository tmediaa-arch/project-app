<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * مدل «منشن» — جدولِ mentions در پایگاه‌دادهٔ مستأجر.
 *
 * منشنِ چندریختیِ کاربران در پیام/وظیفه/گزارش. فقط ستونِ created_at دارد.
 *
 * روابط:
 *  - morphTo(mentionable) : موجودیتِ حاویِ منشن (چندریختی).
 *  - belongsTo(User)      : کاربرِ منشن‌شده و منشن‌کننده.
 */
class Mention extends Model
{
    /** فقط ستونِ created_at دارد. */
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'seen_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    /** موجودیتِ حاویِ منشن (چندریختی). */
    public function mentionable(): MorphTo
    {
        return $this->morphTo();
    }

    /** کاربرِ منشن‌شده. */
    public function mentionedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentioned_user_id');
    }

    /** کاربرِ منشن‌کننده. */
    public function mentionedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mentioned_by_user_id');
    }
}
