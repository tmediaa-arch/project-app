<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «دعوت» — جدولِ invitations در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(User) : دعوت‌کننده (inviter) و کاربرِ پذیرنده (acceptedUser).
 */
class Invitation extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
        ];
    }

    /** دعوت‌کننده. */
    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by_user_id');
    }

    /** کاربرِ ساخته‌شده پس از پذیرشِ دعوت. */
    public function acceptedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'accepted_user_id');
    }
}
