<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «سابقهٔ ورود» — جدولِ login_audits در پایگاه‌دادهٔ مستأجر.
 *
 * ثبتِ ورودهای موفق و ناموفق. فقط ستونِ created_at دارد.
 *
 * رابطه:
 *  - belongsTo(User) : کاربرِ مرتبط (در ورودِ ناموفق ممکن است خالی باشد).
 */
class LoginAudit extends Model
{
    /** فقط ستونِ created_at دارد. */
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'successful' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    /** کاربرِ مرتبط. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
