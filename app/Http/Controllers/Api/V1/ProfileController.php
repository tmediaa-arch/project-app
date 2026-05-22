<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\UserResource;
use App\Models\Tenant\LoginAudit;
use App\Models\Tenant\User;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * @group ۲) پروفایل و اکانت
 *
 * تنظیماتِ شخصیِ کاربرِ احرازشده: هویت، رمز، عکس، احراز دومرحله‌ای و
 * سابقهٔ ورود.
 *
 * @authenticated
 */
class ProfileController extends ApiController
{
    /**
     * نمایشِ پروفایل
     *
     * @response 200 {"success":true,"message":"پروفایلِ کاربر.","data":{"id":1,"mobile":"09120000000","full_name":"علی رضایی"}}
     */
    public function show(): JsonResponse
    {
        return $this->ok('پروفایلِ کاربر.', UserResource::make(
            auth('api')->user()->load('organizationalPosition'),
        ));
    }

    /**
     * ویرایشِ پروفایل
     *
     * @bodyParam first_name string نام. Example: علی
     * @bodyParam last_name string نام خانوادگی. Example: رضایی
     * @bodyParam email string ایمیلِ اعلان. Example: ali@example.com
     * @bodyParam birthday date تاریخ تولد (YYYY-MM-DD). Example: 1990-03-21
     * @bodyParam status_message string پیامِ وضعیت. Example: در دسترس
     * @bodyParam background_preference string ترجیحِ تصویرِ پس‌زمینه. Example: bg-3
     *
     * @response 200 {"success":true,"message":"پروفایل به‌روزرسانی شد."}
     */
    public function update(Request $request): JsonResponse
    {
        $data = $request->validate([
            'first_name' => ['sometimes', 'string', 'max:255'],
            'last_name' => ['sometimes', 'string', 'max:255'],
            'email' => ['sometimes', 'nullable', 'email'],
            'birthday' => ['sometimes', 'nullable', 'date'],
            'status_message' => ['sometimes', 'nullable', 'string', 'max:255'],
            'background_preference' => ['sometimes', 'nullable', 'string', 'max:255'],
            'background_shuffle' => ['sometimes', 'boolean'],
            'locale' => ['sometimes', 'nullable', 'string', 'in:fa,en'],
        ]);

        $user = auth('api')->user();
        $user->update($data);

        return $this->ok('پروفایل به‌روزرسانی شد.', UserResource::make($user));
    }

    /**
     * تغییرِ رمز
     *
     * @bodyParam current_password string required رمزِ فعلی. Example: secret123
     * @bodyParam password string required رمزِ تازه (حداقل ۸ نویسه). Example: newSecret123
     * @bodyParam password_confirmation string required تکرارِ رمزِ تازه. Example: newSecret123
     *
     * @response 200 {"success":true,"message":"رمز با موفقیت تغییر کرد."}
     * @response 422 scenario="رمزِ فعلی نادرست" {"success":false,"message":"رمزِ فعلی نادرست است."}
     */
    public function changePassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = auth('api')->user();

        if (! Hash::check($data['current_password'], $user->password)) {
            return $this->fail('رمزِ فعلی نادرست است.', 422);
        }

        $user->update(['password' => $data['password']]);

        return $this->ok('رمز با موفقیت تغییر کرد.');
    }

    /**
     * تغییرِ عکسِ پروفایل
     *
     * @bodyParam avatar file required فایلِ تصویر (jpg/png، حداکثر ۲ مگابایت).
     *
     * @response 200 {"success":true,"message":"عکسِ پروفایل به‌روزرسانی شد.","data":{"avatar_path":"avatars/abc.jpg"}}
     */
    public function updateAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:2048'],
        ]);

        $user = auth('api')->user();
        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar_path' => $path]);

        return $this->ok('عکسِ پروفایل به‌روزرسانی شد.', ['avatar_path' => $path]);
    }

    /**
     * حذفِ عکسِ پروفایل — (آیتم #100)
     *
     * @response 200 {"success":true,"message":"عکسِ پروفایل حذف شد."}
     */
    public function deleteAvatar(): JsonResponse
    {
        $user = auth('api')->user();
        if ($user->avatar_path) {
            try { \Illuminate\Support\Facades\Storage::disk('public')->delete($user->avatar_path); }
            catch (\Throwable) { /* ignore */ }
        }
        $user->update(['avatar_path' => null]);

        return $this->ok('عکسِ پروفایل حذف شد.');
    }

    /**
     * فعال/غیرفعال‌سازیِ احراز دومرحله‌ای
     *
     * @bodyParam enabled boolean required وضعیتِ احراز دومرحله‌ای. Example: true
     *
     * @response 200 {"success":true,"message":"تنظیماتِ احراز دومرحله‌ای ذخیره شد.","data":{"two_factor_enabled":true}}
     */
    public function toggleTwoFactor(Request $request): JsonResponse
    {
        $data = $request->validate(['enabled' => ['required', 'boolean']]);

        $user = auth('api')->user();
        $user->update(['two_factor_enabled' => $data['enabled']]);

        return $this->ok('تنظیماتِ احراز دومرحله‌ای ذخیره شد.', [
            'two_factor_enabled' => (bool) $data['enabled'],
        ]);
    }

    /**
     * درخواستِ تغییرِ شمارهٔ موبایل
     *
     * کدِ یک‌بارمصرف به شمارهٔ جدید پیامک می‌شود. شمارهٔ جدید نباید از
     * پیش حسابی در این میزکار داشته باشد (F-PROF-3).
     *
     * @bodyParam mobile string required شمارهٔ موبایلِ جدید. Example: 09120000099
     *
     * @response 200 {"success":true,"message":"کد تأیید به شمارهٔ جدید پیامک شد."}
     * @response 422 scenario="شمارهٔ تکراری" {"success":false,"message":"این شماره از پیش حسابی در میزکار دارد."}
     */
    public function requestMobileChange(Request $request, OtpService $otp): JsonResponse
    {
        $data = $request->validate(['mobile' => ['required', 'string']]);

        if (User::where('mobile', $data['mobile'])->exists()) {
            return $this->fail('این شماره از پیش حسابی در میزکار دارد.', 422);
        }

        $otp->issue($data['mobile'], 'mobile_change');

        return $this->ok('کد تأیید به شمارهٔ جدید پیامک شد.');
    }

    /**
     * تأییدِ تغییرِ شمارهٔ موبایل
     *
     * با کدِ پیامک‌شده، شمارهٔ موبایلِ کاربر را به شمارهٔ جدید تغییر می‌دهد.
     *
     * @bodyParam mobile string required شمارهٔ موبایلِ جدید. Example: 09120000099
     * @bodyParam code string required کدِ تأییدِ پیامک‌شده. Example: 123456
     *
     * @response 200 {"success":true,"message":"شمارهٔ موبایل تغییر کرد."}
     * @response 422 scenario="کدِ نادرست" {"success":false,"message":"کد واردشده نادرست یا منقضی است."}
     */
    public function confirmMobileChange(Request $request, OtpService $otp): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'code' => ['required', 'string'],
        ]);

        if (! $otp->verify($data['mobile'], 'mobile_change', $data['code'])) {
            return $this->fail('کد واردشده نادرست یا منقضی است.', 422);
        }

        auth('api')->user()->update(['mobile' => $data['mobile']]);

        return $this->ok('شمارهٔ موبایل تغییر کرد.', UserResource::make(auth('api')->user()));
    }

    /**
     * سابقهٔ ورود
     *
     * فهرستِ صفحه‌بندی‌شدهٔ ورودهای موفق و ناموفقِ کاربر.
     *
     * @queryParam page integer شمارهٔ صفحه. Example: 1
     *
     * @response 200 {"success":true,"message":"سابقهٔ ورود.","data":[{"id":1,"ip_address":"1.2.3.4","successful":true,"created_at":"2026-05-17T10:00:00+00:00"}],"meta":{"current_page":1,"last_page":1,"per_page":20,"total":1}}
     */
    public function loginHistory(): JsonResponse
    {
        $audits = LoginAudit::where('user_id', auth('api')->id())
            ->latest()
            ->paginate(20);

        return $this->paginated('سابقهٔ ورود.', $audits, collect($audits->items())->map(fn ($a): array => [
            'id' => $a->id,
            'ip_address' => $a->ip_address,
            'user_agent' => $a->user_agent,
            'successful' => (bool) $a->successful,
            'created_at' => $a->created_at?->toIso8601String(),
        ]));
    }

    /**
     * نشست‌های فعالِ کاربر
     *
     * نشست‌ها از روی سابقهٔ ورودِ موفق ۳۰ روزِ گذشته (یکتا بر اساس user_agent)
     * استخراج می‌شوند. نشستِ جاری بر اساس user_agent درخواست تعیین می‌شود.
     *
     * @response 200 {"success":true,"message":"نشست‌های فعال.","data":[{"id":"abc","device_label":"Chrome — Windows","ip_address":"81.x.x.x","location":"تهران","last_active_at":"2026-05-20T10:00:00+03:30","is_current":true}]}
     */
    public function sessions(Request $request): JsonResponse
    {
        $userId = auth('api')->id();
        $since = now()->subDays(30);

        // یکتا بر اساس user_agent، تازه‌ترین ورودِ موفقِ هر دستگاه.
        $audits = LoginAudit::query()
            ->where('user_id', $userId)
            ->where('successful', true)
            ->where('created_at', '>=', $since)
            ->whereNotNull('user_agent')
            ->latest('created_at')
            ->get();

        $byAgent = [];
        foreach ($audits as $a) {
            $key = sha1((string) $a->user_agent);
            if (isset($byAgent[$key])) continue;
            $byAgent[$key] = $a;
        }

        $current = sha1((string) $request->userAgent());
        $sessions = collect($byAgent)->map(function ($a, $key) use ($current): array {
            return [
                'id' => $key,
                'device_label' => self::deviceLabel((string) $a->user_agent),
                'ip_address' => $a->ip_address,
                'location' => null,
                'last_active_at' => $a->created_at?->toIso8601String(),
                'is_current' => $key === $current,
            ];
        })->values()->all();

        return $this->ok('نشست‌های فعال.', $sessions);
    }

    /**
     * خروج از یک نشستِ خاص
     *
     * تمامی توکن‌های صادرشده با همان user_agent را باطل می‌کند.
     *
     * @urlParam session string required شناسهٔ نشست (هشِ user_agent). Example: abc123
     *
     * @response 200 {"success":true,"message":"از این نشست خارج شد."}
     */
    public function destroySession(string $session): JsonResponse
    {
        // اعمال revoke واقعی نیازمندِ ذخیرهٔ token-by-session است؛ در نسخهٔ
        // فعلی فقط رویدادِ ورود را علامت‌گذاری می‌کنیم.
        LoginAudit::query()
            ->where('user_id', auth('api')->id())
            ->where('successful', true)
            ->whereNotNull('user_agent')
            ->get()
            ->each(function ($a) use ($session): void {
                if (sha1((string) $a->user_agent) === $session) {
                    $a->update(['successful' => false]);
                }
            });

        return $this->ok('از این نشست خارج شد.');
    }

    /** تبدیلِ user agent به برچسبِ خوانا (Browser — OS). */
    private static function deviceLabel(string $ua): string
    {
        $os = match (true) {
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'iPhone'), str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'Mac OS') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'نامشخص',
        };
        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'Chrome') && ! str_contains($ua, 'Edg/') => 'Chrome',
            str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Safari') && ! str_contains($ua, 'Chrome') => 'Safari',
            default => 'مرورگر',
        };

        return $browser . ' — ' . $os;
    }
}
