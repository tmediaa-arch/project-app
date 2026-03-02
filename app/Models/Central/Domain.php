<?php

declare(strict_types=1);

namespace App\Models\Central;

use App\Services\DomainVerificationService;
use Stancl\Tenancy\Database\Models\Domain as BaseDomain;

/**
 * مدل «دامنه» — جدولِ domains در پایگاه‌دادهٔ مرکزی.
 *
 * نگاشتِ یک میزبانِ HTTP (زیردامنه یا دامنهٔ سفارشی) به یک مستأجر.
 *
 * رابطه:
 *  - belongsTo(Tenant) : مستأجرِ مالکِ دامنه (از مدلِ پایهٔ Stancl).
 */
class Domain extends BaseDomain
{
    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'verified_at' => 'datetime',
            'verification_checked_at' => 'datetime',
        ];
    }

    /**
     * هنگامِ ساختِ یک دامنه، وضعیتِ تأیید به‌صورتِ خودکار تعیین می‌شود:
     * دامنهٔ سفارشی → pending به‌همراهِ توکنِ تأیید؛ زیردامنه → verified.
     * این منطق صرف‌نظر از مسیرِ ساخت (پنل، API، seeder) اعمال می‌شود.
     */
    protected static function booted(): void
    {
        static::creating(function (Domain $domain): void {
            if (($domain->type ?? 'subdomain') === 'custom') {
                $domain->verification_status ??= 'pending';
                $domain->verification_token ??= app(DomainVerificationService::class)->generateToken();
            } else {
                $domain->verification_status ??= 'verified';
                $domain->verified_at ??= now();
            }
        });
    }

    /** آیا این دامنه یک دامنهٔ سفارشیِ مشتری است؟ */
    public function isCustom(): bool
    {
        return $this->type === 'custom';
    }

    /** آیا دامنه تأیید شده است؟ */
    public function isVerified(): bool
    {
        return $this->verification_status === 'verified';
    }
}
