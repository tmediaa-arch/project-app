<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «تیکت پشتیبانی» — جدولِ support_tickets در پایگاه‌دادهٔ مرکزی.
 *
 * روابط:
 *  - belongsTo(Tenant)        : مستأجرِ ثبت‌کننده.
 *  - belongsTo(SystemAdmin)   : اپراتورِ رسیدگی‌کننده.
 *  - hasMany(SupportMessage)  : رشتهٔ گفت‌وگوی تیکت.
 */
class SupportTicket extends Model
{
    use CentralConnection;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'closed_at' => 'datetime',
        ];
    }

    /** مستأجرِ ثبت‌کننده. */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** اپراتورِ رسیدگی‌کننده. */
    public function assignedAdmin(): BelongsTo
    {
        return $this->belongsTo(SystemAdmin::class, 'assigned_admin_id');
    }

    /** پیام‌های تیکت. */
    public function messages(): HasMany
    {
        return $this->hasMany(SupportMessage::class);
    }
}
