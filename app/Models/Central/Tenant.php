<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

/**
 * مدل «مستأجر» — جدولِ tenants در پایگاه‌دادهٔ مرکزی.
 *
 * هر نمونه یک مشتری/سازمان است و مرزِ چندمستأجری را تعریف می‌کند؛
 * هر مستأجر یک پایگاه‌دادهٔ اختصاصی دارد (وارثِ مدلِ Stancl).
 *
 * روابط:
 *  - hasMany(Domain)        : دامنه‌های مستأجر (از تریتِ HasDomains).
 *  - belongsTo(Plan)        : پلنِ فعالِ جاری.
 *  - hasOne(Branding)       : پیکربندیِ سفیدبرچسب.
 *  - hasMany(Subscription)  : اشتراک‌ها/لایسنس‌ها.
 *  - hasMany(PlanChange)    : تاریخچهٔ تغییر پلن.
 *  - hasMany(Invoice)       : فاکتورها.
 *  - hasMany(SupportTicket) : تیکت‌های پشتیبانی.
 *  - hasMany(PlatformAuditLog) : دسترسی‌های ممیزی‌شده.
 */
class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase;
    use HasDomains;

    /** ستون‌های واقعیِ جدول (غیرِ ستونِ مجازیِ data). */
    public static function getCustomColumns(): array
    {
        return [
            'id',
            'name',
            'slug',
            'database_name',
            'plan_id',
            'status',
            'storage_used_bytes',
            'user_count',
            'last_activity_at',
        ];
    }

    protected function casts(): array
    {
        return [
            'last_activity_at' => 'datetime',
            'storage_used_bytes' => 'integer',
            'user_count' => 'integer',
        ];
    }

    /** پلنِ فعالِ مستأجر. */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /** پیکربندیِ برندِ سفیدبرچسب. */
    public function branding(): HasOne
    {
        return $this->hasOne(Branding::class);
    }

    /** همهٔ اشتراک‌ها/لایسنس‌ها. */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /** اشتراکِ فعالِ جاری. */
    public function activeSubscription(): HasOne
    {
        return $this->hasOne(Subscription::class)->where('status', 'active')->latestOfMany();
    }

    /** تاریخچهٔ تغییر پلن. */
    public function planChanges(): HasMany
    {
        return $this->hasMany(PlanChange::class);
    }

    /** فاکتورها. */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /** تیکت‌های پشتیبانی. */
    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class);
    }

    /** لاگ ممیزیِ دسترسیِ اپراتورها. */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(PlatformAuditLog::class);
    }
}
