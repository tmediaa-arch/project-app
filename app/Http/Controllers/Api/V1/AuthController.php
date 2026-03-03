<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\UserResource;
use App\Models\Tenant\Invitation;
use App\Models\Tenant\LoginAudit;
use App\Models\Tenant\User;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

/**
 * @group ۱) احراز هویت
 *
 * مدیریتِ ورود، احراز دومرحله‌ای، توکنِ JWT و بازیابیِ رمزِ کاربرانِ میزکار.
 *
 * جریانِ کلی: «ورود» → در صورتِ فعال‌بودنِ ۲مرحله‌ای، «کد دومرحله‌ای» →
 * دریافتِ `access_token` → ارسالِ آن در هدرِ `Authorization: Bearer <token>`.
 */
class AuthController extends ApiController
{
    public function __construct(private readonly OtpService $otp) {}

    /**
     * ورود
     *
     * احراز هویت با شمارهٔ موبایل و رمز عبور. اگر احراز دومرحله‌ایِ کاربر
     * فعال باشد، یک کدِ یک‌بارمصرف پیامک می‌شود و باید با endpointِ
     * «کد دومرحله‌ای» تکمیل شود؛ در غیر این صورت توکنِ JWT بازمی‌گردد.
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required شمارهٔ موبایل. Example: 09120000000
     * @bodyParam password string required رمز عبور. Example: secret123
     *
     * @response 200 scenario="ورودِ موفق" {"success":true,"message":"ورود موفق بود.","data":{"access_token":"eyJhbGciOi...","token_type":"bearer","expires_in":3600,"user":{"id":1,"full_name":"علی رضایی","role":"owner"}}}
     * @response 200 scenario="نیازمندِ کدِ دومرحله‌ای" {"success":true,"message":"کدِ تأیید پیامک شد.","data":{"requires_two_factor":true}}
     * @response 422 scenario="اعتبارنامهٔ نادرست" {"success":false,"message":"شمارهٔ موبایل یا رمز عبور نادرست است."}
     */
    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('mobile', $data['mobile'])->first();

        if ($user === null || ! Hash::check($data['password'], $user->password)) {
            $this->recordLogin($request, $data['mobile'], $user?->id, false);

            return $this->fail('شمارهٔ موبایل یا رمز عبور نادرست است.', 422);
        }

        if ($user->status !== 'active') {
            return $this->fail('این اکانت غیرفعال شده است.', 403);
        }

        if ($user->two_factor_enabled) {
            $this->otp->issue($user->mobile, 'login_2fa');

            return $this->ok('کدِ تأیید پیامک شد.', ['requires_two_factor' => true]);
        }

        $this->recordLogin($request, $user->mobile, $user->id, true);

        return $this->ok('ورود موفق بود.', $this->tokenPayload((string) auth('api')->login($user), $user));
    }

    /**
     * تأییدِ کدِ دومرحله‌ای
     *
     * تکمیلِ ورود با کدِ یک‌بارمصرفی که پس از مرحلهٔ «ورود» پیامک شده است.
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required شمارهٔ موبایل. Example: 09120000000
     * @bodyParam code string required کدِ شش‌رقمیِ پیامک‌شده. Example: 123456
     *
     * @response 200 scenario="موفق" {"success":true,"message":"ورود موفق بود.","data":{"access_token":"eyJhbGciOi...","token_type":"bearer","expires_in":3600}}
     * @response 422 scenario="کدِ نادرست" {"success":false,"message":"کدِ واردشده نادرست یا منقضی است."}
     */
    public function twoFactor(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'code' => ['required', 'string'],
        ]);

        if (! $this->otp->verify($data['mobile'], 'login_2fa', $data['code'])) {
            return $this->fail('کدِ واردشده نادرست یا منقضی است.', 422);
        }

        $user = User::where('mobile', $data['mobile'])->firstOrFail();
        $this->recordLogin($request, $user->mobile, $user->id, true);

        return $this->ok('ورود موفق بود.', $this->tokenPayload((string) auth('api')->login($user), $user));
    }

    /**
     * کاربرِ جاری
     *
     * بازگرداندنِ پروفایلِ کاربرِ احرازشده از روی توکن.
     *
     * @authenticated
     *
     * @response 200 {"success":true,"message":"اطلاعاتِ کاربرِ جاری.","data":{"id":1,"mobile":"09120000000","full_name":"علی رضایی","role":"owner"}}
     */
    public function me(): JsonResponse
    {
        $user = auth('api')->user()->load('organizationalPosition');

        return $this->ok('اطلاعاتِ کاربرِ جاری.', UserResource::make($user));
    }

    /**
     * تازه‌سازیِ توکن
     *
     * صدورِ یک `access_token` تازه پیش از انقضای توکنِ جاری.
     *
     * @authenticated
     *
     * @response 200 {"success":true,"message":"توکن تازه شد.","data":{"access_token":"eyJhbGciOi...","token_type":"bearer","expires_in":3600}}
     */
    public function refresh(): JsonResponse
    {
        return $this->ok('توکن تازه شد.', $this->tokenPayload((string) auth('api')->refresh()));
    }

    /**
     * خروج
     *
     * باطل‌کردنِ توکنِ جاری.
     *
     * @authenticated
     *
     * @response 200 {"success":true,"message":"خروج انجام شد."}
     */
    public function logout(): JsonResponse
    {
        auth('api')->logout();

        return $this->ok('خروج انجام شد.');
    }

    /**
     * فراموشیِ رمز
     *
     * ارسالِ کدِ یک‌بارمصرف برای بازیابیِ رمز. پاسخ همیشه موفق است
     * (برای جلوگیری از افشای وجود/نبودِ شماره).
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required شمارهٔ موبایل. Example: 09120000000
     *
     * @response 200 {"success":true,"message":"اگر این شماره ثبت شده باشد، کدِ بازیابی پیامک می‌شود."}
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $data = $request->validate(['mobile' => ['required', 'string']]);

        if (User::where('mobile', $data['mobile'])->exists()) {
            $this->otp->issue($data['mobile'], 'password_reset');
        }

        return $this->ok('اگر این شماره ثبت شده باشد، کدِ بازیابی پیامک می‌شود.');
    }

    /**
     * بازنشانیِ رمز
     *
     * تعیینِ رمزِ تازه با کدِ یک‌بارمصرفِ بازیابی.
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required شمارهٔ موبایل. Example: 09120000000
     * @bodyParam code string required کدِ بازیابیِ پیامک‌شده. Example: 123456
     * @bodyParam password string required رمزِ تازه (حداقل ۸ نویسه). Example: newSecret123
     * @bodyParam password_confirmation string required تکرارِ رمزِ تازه. Example: newSecret123
     *
     * @response 200 {"success":true,"message":"رمز با موفقیت تغییر کرد."}
     * @response 422 scenario="کدِ نادرست" {"success":false,"message":"کدِ بازیابی نادرست یا منقضی است."}
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'code' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! $this->otp->verify($data['mobile'], 'password_reset', $data['code'])) {
            return $this->fail('کدِ بازیابی نادرست یا منقضی است.', 422);
        }

        User::where('mobile', $data['mobile'])->firstOrFail()
            ->update(['password' => $data['password']]);

        return $this->ok('رمز با موفقیت تغییر کرد.');
    }

    /**
     * مشاهدهٔ دعوت‌نامه
     *
     * نمایشِ جزئیاتِ یک دعوت‌نامه از روی توکنِ آن (پیش از پذیرش).
     *
     * @unauthenticated
     *
     * @urlParam token string required توکنِ دعوت‌نامه. Example: inv_a1b2c3
     *
     * @response 200 {"success":true,"message":"دعوت‌نامه معتبر است.","data":{"mobile":"09120000000","type":"member","status":"pending"}}
     * @response 404 {"success":false,"message":"موردِ درخواستی یافت نشد."}
     */
    public function showInvitation(string $token): JsonResponse
    {
        $invitation = Invitation::where('token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        return $this->ok('دعوت‌نامه معتبر است.', [
            'mobile' => $invitation->mobile,
            'type' => $invitation->type,
            'status' => $invitation->status,
        ]);
    }

    /**
     * پذیرشِ دعوت‌نامه
     *
     * ساختِ اکانتِ کاربر از روی دعوت‌نامه و صدورِ توکنِ JWT.
     *
     * @unauthenticated
     *
     * @urlParam token string required توکنِ دعوت‌نامه. Example: inv_a1b2c3
     * @bodyParam first_name string required نام. Example: علی
     * @bodyParam last_name string required نام خانوادگی. Example: رضایی
     * @bodyParam password string required رمز عبور (حداقل ۸ نویسه). Example: secret123
     * @bodyParam password_confirmation string required تکرارِ رمز. Example: secret123
     *
     * @response 201 {"success":true,"message":"اکانت ساخته شد.","data":{"access_token":"eyJhbGciOi...","token_type":"bearer","expires_in":3600}}
     */
    public function acceptInvitation(string $token, Request $request): JsonResponse
    {
        $invitation = Invitation::where('token', $token)
            ->where('status', 'pending')
            ->firstOrFail();

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'mobile' => $invitation->mobile,
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'password' => $data['password'],
            'role' => $invitation->type === 'guest' ? 'guest' : 'member',
            'status' => 'active',
        ]);

        $invitation->update(['status' => 'accepted', 'accepted_user_id' => $user->id]);

        return $this->created('اکانت ساخته شد.', $this->tokenPayload((string) auth('api')->login($user), $user));
    }

    /**
     * ساختِ پوششِ استانداردِ توکن.
     *
     * @return array<string, mixed>
     */
    private function tokenPayload(string $token, ?User $user = null): array
    {
        $payload = [
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ];

        if ($user !== null) {
            $payload['user'] = UserResource::make($user);
        }

        return $payload;
    }

    /** ثبتِ تلاشِ ورود در سابقهٔ ورود. */
    private function recordLogin(Request $request, string $mobile, ?int $userId, bool $successful): void
    {
        LoginAudit::create([
            'user_id' => $userId,
            'mobile_attempted' => $mobile,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'successful' => $successful,
            'created_at' => now(),
        ]);
    }
}
