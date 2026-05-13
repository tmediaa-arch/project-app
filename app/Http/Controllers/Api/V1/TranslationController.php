<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

/**
 * @group ۲۲) ترجمه‌ها
 *
 * صدور فایل‌های زبانیِ Laravel به‌صورتِ JSON برای مصرفِ فرانتِ React.
 *
 * زبان از این منابع به ترتیبِ اولویت تعیین می‌شود:
 *   1) پارامترِ `locale` در URL
 *   2) ترجیحِ زبانِ کاربرِ احرازشده
 *   3) `config('app.locale')`
 *
 * @unauthenticated
 */
class TranslationController extends ApiController
{
    /** زبان‌های پشتیبانی‌شدهٔ این نسخه. */
    private const SUPPORTED = ['fa', 'en'];

    /**
     * فایلِ ترجمه‌ها برای یک زبان
     *
     * @queryParam locale string زبانِ موردِ درخواست. Example: fa
     *
     * @response 200 {"success":true,"message":"ترجمه‌ها","data":{"locale":"fa","translations":{"common":{"save":"ذخیره"}}}}
     */
    public function show(Request $request, ?string $locale = null): JsonResponse
    {
        $locale = $this->resolveLocale($locale ?? $request->query('locale'));

        // فقط فایلِ ui.php را برمی‌گردانیم — مرکزِ یکپارچهٔ متون UI.
        // اگر در آینده فایل‌های بیشتری اضافه شدند، اینجا merge کنید.
        $translations = (array) trans('ui', [], $locale);

        return $this->ok('ترجمه‌ها', [
            'locale' => $locale,
            'direction' => $locale === 'fa' ? 'rtl' : 'ltr',
            'fallback' => (string) config('app.fallback_locale', 'en'),
            'translations' => $translations,
        ]);
    }

    /**
     * فهرستِ زبان‌های پشتیبانی‌شده — برای منوی انتخابِ زبان.
     *
     * @response 200 {"success":true,"message":"زبان‌های موجود","data":[{"code":"fa","name":"فارسی","native":"فارسی","direction":"rtl"},{"code":"en","name":"English","native":"English","direction":"ltr"}]}
     */
    public function locales(): JsonResponse
    {
        return $this->ok('زبان‌های موجود', [
            ['code' => 'fa', 'name' => 'Persian', 'native' => 'فارسی', 'direction' => 'rtl'],
            ['code' => 'en', 'name' => 'English', 'native' => 'English', 'direction' => 'ltr'],
        ]);
    }

    /** تعیینِ زبانِ نهایی با اعتبارسنجی. */
    private function resolveLocale(?string $requested): string
    {
        $candidate = $requested
            ?: optional(auth('api')->user())->locale
            ?: App::getLocale();

        return in_array($candidate, self::SUPPORTED, true) ? $candidate : (string) config('app.fallback_locale', 'en');
    }
}
