<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Tenant\ActivationCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * سرویسِ کدِ یک‌بارمصرف (OTP).
 *
 * صدور و راستی‌آزماییِ کدهای پیامکی برای احراز دومرحله‌ای و بازیابیِ رمز.
 * ارسالِ پیامک از طریقِ سرویسِ کاوه‌نگار (متدِ Lookup) انجام می‌شود؛ اگر
 * کلیدِ سرویس تنظیم نشده باشد (محیطِ توسعه) کد فقط در لاگ ثبت می‌شود.
 */
class OtpService
{
    /** مدتِ اعتبارِ کد به دقیقه. */
    private const TTL_MINUTES = 10;

    public function __construct(private readonly KavenegarSmsService $sms) {}

    /** صدورِ یک کدِ تازه، ثبتِ آن و ارسالِ پیامک. */
    public function issue(string $mobile, string $purpose): void
    {
        $code = (string) random_int(100000, 999999);

        ActivationCode::create([
            'mobile' => $mobile,
            'code_hash' => Hash::make($code),
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
        ]);

        if (! $this->sms->isConfigured()) {
            Log::info("OTP issued (sms disabled): mobile={$mobile} purpose={$purpose} code={$code}");

            return;
        }

        $this->sms->lookup($mobile, $this->templateFor($purpose), $code);
    }

    /** نگاشتِ مقصودِ OTP به نامِ الگوی کاوه‌نگار. */
    private function templateFor(string $purpose): string
    {
        $template = config("services.kavenegar.templates.{$purpose}");

        if (! is_string($template) || $template === '') {
            $template = (string) config('services.kavenegar.templates.login_2fa', 'verify');
        }

        return $template;
    }

    /** راستی‌آزماییِ کد و مصرفِ آن در صورتِ درستی. */
    public function verify(string $mobile, string $purpose, string $code): bool
    {
        $record = ActivationCode::query()
            ->where('mobile', $mobile)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if ($record === null || ! Hash::check($code, $record->code_hash)) {
            $record?->increment('attempts');

            return false;
        }

        $record->update(['consumed_at' => now()]);

        return true;
    }

    /**
     * راستی‌آزمایی بدونِ مصرفِ کد — برای پیش‌بررسی در فلوی wizard.
     *
     * کد همچنان معتبر می‌ماند و در مرحلهٔ بعد با verify() مصرف خواهد شد.
     */
    public function verifyWithoutConsume(string $mobile, string $purpose, string $code): bool
    {
        $record = ActivationCode::query()
            ->where('mobile', $mobile)
            ->where('purpose', $purpose)
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if ($record === null || ! Hash::check($code, $record->code_hash)) {
            $record?->increment('attempts');

            return false;
        }

        return true;
    }
}
