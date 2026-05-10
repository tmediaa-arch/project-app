<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

/**
 * کلاینتِ سرویسِ پیامکِ کاوه‌نگار — متدِ Verify Lookup.
 *
 * این متد برای ارسالِ کدهای احرازِ هویت، رمزِ یک‌بارمصرف و دادهٔ ساختاری
 * (سفارش، فاکتور و …) به کار می‌رود؛ پیامک‌هایش بالاترین اولویت را
 * دارند و فیلتر نمی‌شوند. الگوی پیامک باید پیش‌تر در پنلِ کاوه‌نگار
 * تعریف و تأیید شده باشد.
 *
 * مرجع: https://kavenegar.com/rest.html#sms-lookup
 */
class KavenegarSmsService
{
    /** نگاشتِ کدهای خطای کاوه‌نگار به پیامِ فارسیِ کاربرپسند. */
    private const ERROR_MESSAGES = [
        418 => 'اعتبارِ سرویسِ پیامک کافی نیست.',
        422 => 'دادهٔ ارسالی به سرویسِ پیامک نامعتبر است.',
        424 => 'الگوی پیامکِ تعریف‌شده پیدا نشد یا تأیید نشده است.',
        426 => 'ارسالِ این پیامک نیازمندِ فعال‌سازیِ سرویسِ پیشرفته است.',
        428 => 'ارسالِ کد از طریقِ تماسِ تلفنی برای این توکن ممکن نیست.',
        431 => 'ساختارِ کد برای ارسال نامعتبر است (فاصله/خطِ جدید مجاز نیست).',
        432 => 'پارامترِ token در متنِ الگو تعریف نشده است.',
        607 => 'نامِ تگِ انتخاب‌شده نامعتبر است.',
    ];

    /** آیا کلیدِ سرویس تنظیم شده است؟ */
    public function isConfigured(): bool
    {
        return filled(config('services.kavenegar.api_key'));
    }

    /**
     * ارسالِ یک پیامِ احرازِ هویتی با متدِ Lookup.
     *
     * @param  string  $receptor شمارهٔ گیرنده (داخلی 09xxxxxxxxx یا بین‌المللی 00…)
     * @param  string  $template نامِ الگوی تعریف‌شده در پنلِ کاوه‌نگار
     * @param  string  $token مقدارِ %token در الگو (بدونِ فاصله، حداکثر ۱۰۰ کاراکتر)
     * @param  string|null  $token2 مقدارِ %token2
     * @param  string|null  $token3 مقدارِ %token3
     * @param  string|null  $token10 مقدارِ %token10 (تا ۵ فاصلهٔ خالی مجاز)
     * @param  string|null  $token20 مقدارِ %token20 (تا ۸ فاصلهٔ خالی مجاز)
     * @param  string  $type نوعِ پیام: sms (پیش‌فرض) | call (تماسِ تلفنی)
     * @param  string|null  $tag نامِ تگ از پیش تعریف‌شده در پنل
     *
     * @return array{messageid:int|string|null, status:int, statustext:string, cost:int}
     *
     * @throws HttpException در صورتِ خطای سرویس یا اتصال — با کدِ ۵۰۲ و پیامِ فارسی.
     * @throws RuntimeException اگر سرویس پیکربندی نشده باشد.
     */
    public function lookup(
        string $receptor,
        string $template,
        string $token,
        ?string $token2 = null,
        ?string $token3 = null,
        ?string $token10 = null,
        ?string $token20 = null,
        string $type = 'sms',
        ?string $tag = null,
    ): array {
        if (! $this->isConfigured()) {
            throw new RuntimeException('سرویسِ پیامکِ کاوه‌نگار پیکربندی نشده است.');
        }

        $url = rtrim((string) config('services.kavenegar.base_url'), '/')
            . '/v1/' . config('services.kavenegar.api_key') . '/verify/lookup.json';

        $payload = array_filter([
            'receptor' => $receptor,
            'template' => $template,
            'token' => $token,
            'token2' => $token2,
            'token3' => $token3,
            'token10' => $token10,
            'token20' => $token20,
            'type' => $type !== 'sms' ? $type : null,
            'tag' => $tag,
        ], fn ($value) => $value !== null && $value !== '');

        try {
            $response = Http::asForm()
                ->timeout((int) config('services.kavenegar.timeout', 10))
                ->post($url, $payload);
        } catch (ConnectionException $e) {
            report($e);
            throw new HttpException(502, 'اتصال به سرویسِ پیامک ناموفق بود.');
        } catch (Throwable $e) {
            report($e);
            throw new HttpException(502, 'خطای نامشخص در ارسالِ پیامک.');
        }

        $body = $response->json();
        if (! is_array($body) || ! isset($body['return']['status'])) {
            throw new HttpException(502, 'پاسخِ نامعتبر از سرویسِ پیامک.');
        }

        $status = (int) $body['return']['status'];
        if ($status !== 200) {
            $message = self::ERROR_MESSAGES[$status] ?? ('ارسالِ پیامک ناموفق بود (کد ' . $status . ').');
            throw new HttpException(502, $message);
        }

        $entry = $body['entries'][0] ?? [];

        return [
            'messageid' => $entry['messageid'] ?? null,
            'status' => (int) ($entry['status'] ?? 0),
            'statustext' => (string) ($entry['statustext'] ?? ''),
            'cost' => (int) ($entry['cost'] ?? 0),
        ];
    }

    /**
     * ارسالِ پیامِ متنی ساده (sms/send).
     *
     * در محیطِ توسعه (بدونِ کلید) فقط در لاگ ثبت می‌شود تا توسعه نشکند.
     *
     * @return array{messageid:int|string|null, status:int}
     */
    public function send(string $receptor, string $message): array
    {
        if (! $this->isConfigured()) {
            \Illuminate\Support\Facades\Log::info("SMS (dev): to={$receptor} body={$message}");

            return ['messageid' => null, 'status' => 200];
        }

        $url = rtrim((string) config('services.kavenegar.base_url'), '/')
            . '/v1/' . config('services.kavenegar.api_key') . '/sms/send.json';

        try {
            $response = Http::asForm()
                ->timeout((int) config('services.kavenegar.timeout', 10))
                ->post($url, ['receptor' => $receptor, 'message' => $message]);
        } catch (Throwable $e) {
            report($e);
            throw new HttpException(502, 'اتصال به سرویسِ پیامک ناموفق بود.');
        }

        $body = $response->json();
        $status = (int) ($body['return']['status'] ?? 0);

        return [
            'messageid' => $body['entries'][0]['messageid'] ?? null,
            'status' => $status,
        ];
    }
}
