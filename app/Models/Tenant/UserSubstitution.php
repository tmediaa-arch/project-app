<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «جانشینی کاربر» — جدولِ user_substitutions در پایگاه‌دادهٔ مستأجر.
 *
 * عملیاتِ جایگزینیِ یک کاربر با کاربرِ دیگر برای فرایندِ خروج/تحویلِ کار.
 *
 * روابط:
 *  - belongsTo(User) : کاربرِ مبدأ (fromUser)، مقصد (toUser) و انجام‌دهنده (performer).
 */
class UserSubstitution extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'scope_tasks' => 'boolean',
            'scope_chats' => 'boolean',
            'scope_customer_files' => 'boolean',
            'performed_at' => 'datetime',
        ];
    }

    /** کاربرِ مبدأ (تحویل‌دهنده). */
    public function fromUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    /** کاربرِ مقصد (جانشین). */
    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    /** انجام‌دهندهٔ عملیات. */
    public function performer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by_user_id');
    }
}
