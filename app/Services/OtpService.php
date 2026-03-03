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
 * ارسالِ واقعیِ پیامک به درگاهِ پیامک سپرده می‌شود؛ این‌جا فقط ثبت و
 * (در محیطِ توسعه) لاگ می‌شود.
 */
class OtpService
{
    /** مدتِ اعتبارِ کد به دقیقه. */
    private const TTL_MINUTES = 10;

    /** صدورِ یک کدِ تازه و ثبتِ آن. */
    public function issue(string $mobile, string $purpose): void
    {
        $code = (string) random_int(100000, 999999);

        ActivationCode::create([
            'mobile' => $mobile,
            'code_hash' => Hash::make($code),
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
        ]);

        // در محیطِ تولید این کد با درگاهِ پیامک ارسال می‌شود.
        Log::info("OTP issued: mobile={$mobile} purpose={$purpose} code={$code}");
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
}
