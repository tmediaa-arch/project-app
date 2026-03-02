<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Central\Domain;
use App\Models\Central\Tenant;
use Illuminate\Support\Str;

/**
 * سرویسِ تأییدِ دامنهٔ سفارشی.
 *
 * جریانِ کار:
 *  ۱. مشتری/اپراتور یک دامنهٔ سفارشی اضافه می‌کند → یک «توکنِ تأیید»
 *     تولید و وضعیت روی pending تنظیم می‌شود.
 *  ۲. مشتری در DNS دامنهٔ خود دو رکورد می‌سازد:
 *     - یک رکوردِ TXT با مقدارِ توکن → اثباتِ مالکیتِ دامنه.
 *     - یک رکوردِ CNAME به سرورِ ما → هدایتِ ترافیکِ دامنه.
 *  ۳. این سرویس با dns_get_record رکوردِ TXT را بررسی می‌کند و در صورتِ
 *     یافتنِ توکن، دامنه را verified می‌کند.
 *
 * این سرویس همان «سرویسِ تأییدِ DNS سرورِ ما» است که در پنل landlord
 * برای افزودنِ دامنهٔ سفارشیِ مستأجر استفاده می‌شود.
 */
class DomainVerificationService
{
    /** پیشوندِ نامِ رکوردِ TXT تأیید. */
    public const TXT_PREFIX = '_project-app-challenge';

    /** ساختِ یک توکنِ تأییدِ یکتا برای یک دامنه. */
    public function generateToken(): string
    {
        return 'project-app-domain-verification=' . Str::random(40);
    }

    /** نامِ کاملِ رکوردِ TXT که مشتری باید در DNS بسازد. */
    public function txtRecordHost(Domain $domain): string
    {
        return self::TXT_PREFIX . '.' . $domain->domain;
    }

    /** میزبانِ هدفِ رکوردِ CNAME — سرورِ پلتفرمِ ما. */
    public function cnameTarget(): string
    {
        $fallback = 'app.' . (parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'example.com');

        return (string) config('tenancy.custom_domain_cname', $fallback);
    }

    /**
     * دستورالعملِ رکوردهای DNS که مشتری باید بسازد — برای نمایش در پنل.
     *
     * @return array<int, array<string, string>>
     */
    public function dnsInstructions(Domain $domain): array
    {
        return [
            [
                'type' => 'TXT',
                'host' => $this->txtRecordHost($domain),
                'value' => (string) $domain->verification_token,
                'purpose' => 'اثباتِ مالکیتِ دامنه',
            ],
            [
                'type' => 'CNAME',
                'host' => $domain->domain,
                'value' => $this->cnameTarget(),
                'purpose' => 'هدایتِ ترافیکِ دامنه به سرورِ پلتفرم',
            ],
        ];
    }

    /**
     * بررسیِ رکوردِ TXT دامنه در DNS و به‌روزرسانیِ وضعیتِ تأیید.
     *
     * @return bool نتیجهٔ تأیید (true یعنی توکن در DNS یافت شد)
     */
    public function verify(Domain $domain): bool
    {
        if (blank($domain->verification_token)) {
            return false;
        }

        $records = @dns_get_record($this->txtRecordHost($domain), DNS_TXT) ?: [];

        $verified = collect($records)
            ->pluck('txt')
            ->map(fn ($value): string => trim((string) $value))
            ->contains($domain->verification_token);

        $domain->forceFill([
            'verification_status' => $verified ? 'verified' : 'failed',
            'verification_checked_at' => now(),
            'verified_at' => $verified ? ($domain->verified_at ?? now()) : null,
        ])->save();

        return $verified;
    }

    /**
     * افزودنِ یک دامنهٔ سفارشیِ تأییدنشده برای یک مستأجر و آغازِ جریانِ تأیید.
     */
    public function startCustomDomain(Tenant $tenant, string $domain): Domain
    {
        return $tenant->domains()->create([
            'domain' => mb_strtolower(trim($domain)),
            'type' => 'custom',
            'is_primary' => false,
            'verification_status' => 'pending',
            'verification_token' => $this->generateToken(),
        ]);
    }
}
