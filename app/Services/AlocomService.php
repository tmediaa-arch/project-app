<?php

declare(strict_types=1);

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * کلاینتِ وب‌سرویسِ الوکام — تماسِ صوتی/تصویری.
 *
 * تماس‌ها بیرون از اپلیکیشن و روی دامنهٔ الوکام اجرا می‌شوند؛ این کلاس فقط
 * «رویداد» (اتاقِ تماس) می‌سازد و برای هر کاربر «لینکِ ورودِ مستقیم» می‌گیرد.
 *
 * نکته: مسیرهای ساختِ رویداد و ثبتِ کاربر در مستندِ PDF فقط توصیفی آمده‌اند
 * (تصویری، بدون متن)؛ این مسیرها بر اساسِ الگوی RESTful حدس زده شده و در
 * ثابت‌های زیر متمرکزند. در صورتِ تفاوت، آن‌ها را با مستندِ رسمیِ الوکام در
 * https://pnlapi.alocom.co/api/documentation تطبیق دهید.
 */
class AlocomService
{
    private const ROUTE_LOGIN = '/api/v1/auth/login';
    private const ROUTE_EVENTS = '/api/v1/events';
    private const ROUTE_EVENT_REGISTER = '/api/v1/events/%s/register';

    /** آیا اعتبارنامهٔ الوکام تنظیم شده است؟ */
    public function isConfigured(): bool
    {
        return filled(config('services.alocom.username'))
            && filled(config('services.alocom.password'))
            && filled(config('services.alocom.agent_service_id'));
    }

    /** توکنِ احرازِ هویتِ الوکام — چند ساعت معتبر است و کش می‌شود. */
    public function token(): string
    {
        return Cache::remember('alocom_token', now()->addHours(2), function (): string {
            $response = Http::asJson()->post($this->url(self::ROUTE_LOGIN), [
                'username' => config('services.alocom.username'),
                'password' => config('services.alocom.password'),
            ]);

            if ($response->failed()) {
                throw new RuntimeException('ورود به سرویسِ الوکام ناموفق بود.');
            }

            $token = $response->json('data.token') ?? $response->json('token');

            if (! is_string($token) || $token === '') {
                throw new RuntimeException('توکنِ الوکام دریافت نشد.');
            }

            return $token;
        });
    }

    /**
     * ساختِ یک رویداد (اتاقِ تماس) در الوکام.
     *
     * @return array{id:int|string, slug:string, link:string|null}
     */
    public function createEvent(string $title, string $slug): array
    {
        $response = Http::asJson()
            ->withToken($this->token())
            ->post($this->url(self::ROUTE_EVENTS), [
                'title' => $title,
                'agent_service_id' => config('services.alocom.agent_service_id'),
                'slug' => $slug,
                'start_by_admin' => 0,
                'status' => 1,
                'guest_access' => 0,
            ]);

        if ($response->failed()) {
            throw new RuntimeException('ساختِ رویدادِ تماس در الوکام ناموفق بود.');
        }

        $data = $response->json('data') ?? $response->json();

        return [
            'id' => $data['id'] ?? $data['event']['id'] ?? null,
            'slug' => $data['slug'] ?? $slug,
            'link' => $data['alocom_link'] ?? null,
        ];
    }

    /**
     * ثبتِ یک کاربر در رویداد و دریافتِ لینکِ ورودِ مستقیم (همراه با توکن).
     *
     * نقش‌ها: teacher (مدیرِ رویداد) | assistant | participant (شرکت‌کننده).
     */
    public function registerUser(int|string $eventId, string $name, string $surname, string $username, string $role = 'participant'): string
    {
        $response = Http::asJson()
            ->withToken($this->token())
            ->post($this->url(sprintf(self::ROUTE_EVENT_REGISTER, $eventId)), [
                'name' => $name,
                'surname' => $surname !== '' ? $surname : $name,
                'username' => $username,
                'role' => $role,
            ]);

        if ($response->failed()) {
            throw new RuntimeException('ثبتِ کاربر در رویدادِ الوکام ناموفق بود.');
        }

        $link = $response->json('data.eventLink') ?? $response->json('eventLink');

        if (! is_string($link) || $link === '') {
            throw new RuntimeException('لینکِ ورود به تماس دریافت نشد.');
        }

        return $link;
    }

    /** آدرسِ کاملِ یک مسیرِ نسبیِ الوکام. */
    private function url(string $path): string
    {
        return rtrim((string) config('services.alocom.base_url'), '/') . $path;
    }
}
