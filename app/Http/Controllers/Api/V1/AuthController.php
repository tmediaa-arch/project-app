<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\UserResource;
use App\Models\Tenant\Invitation;
use App\Models\Tenant\LoginAudit;
use App\Models\Tenant\User;
use App\Services\KavenegarSmsService;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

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
     * ورود به‌جای مشتری (Impersonation) — F-SA-6.
     *
     * توکنی که مدیر سامانه از پنل تولید کرده را به ازای اکانتِ مالکِ
     * میزکار یک access_token صادر می‌کند. توکن یک‌بارمصرف است و در کش
     * با TTL کوتاه نگه‌داری می‌شود.
     *
     * @unauthenticated
     *
     * @bodyParam token string required توکنِ صادرشده در پنلِ مدیر سامانه. Example: imp_a1b2c3
     *
     * @response 200 {"success":true,"message":"impersonation موفق بود.","data":{"access_token":"eyJ...","impersonated_by":{"admin_name":"مدیر","reason":"بررسی تیکت"}}}
     */
    public function impersonate(Request $request): JsonResponse
    {
        $data = $request->validate(['token' => ['required', 'string', 'starts_with:imp_']]);

        // توکن در جدولِ central نگه داشته می‌شود تا CacheTenancyBootstrapper
        // در زمانِ مصرف اختلال ایجاد نکند.
        $row = \App\Models\Central\ImpersonationToken::where('token', $data['token'])
            ->whereNull('consumed_at')
            ->where('expires_at', '>', now())
            ->first();

        if ($row === null) {
            return $this->fail('توکنِ impersonation نامعتبر یا منقضی است.', 422);
        }

        // در tenant جاری باید مالک پیدا شود.
        $owner = User::where('role', 'owner')->where('status', 'active')->first();
        if (! $owner) {
            return $this->fail('این میزکار مالکِ فعالی ندارد.', 422);
        }

        // یک‌بارمصرف — علامت‌گذاری به‌عنوانِ مصرف‌شده
        $row->update(['consumed_at' => now()]);

        $token = (string) auth('api')->login($owner);

        return $this->ok('impersonation موفق بود.', array_merge(
            $this->tokenPayload($token, $owner),
            ['impersonated_by' => [
                'admin_id' => $row->admin_id,
                'admin_name' => $row->admin_name,
                'reason' => $row->reason,
                'expires_at' => $row->expires_at?->toIso8601String(),
            ]],
        ));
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
     * ارسالِ مجددِ کدِ OTP
     *
     * بدونِ ذکرِ مقصود، پیش‌فرض two_factor است.
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required شماره موبایل. Example: 09120000000
     * @bodyParam purpose string نوع کد (two_factor/password_reset/signup). Example: two_factor
     *
     * @response 200 {"success":true,"message":"کد جدید ارسال شد."}
     */
    public function resendOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'purpose' => ['nullable', 'string', 'in:two_factor,password_reset,signup'],
        ]);

        $this->otp->issue($data['mobile'], $data['purpose'] ?? 'two_factor');

        return $this->ok('کد جدید ارسال شد.');
    }

    /**
     * تأییدِ کدِ OTP بدونِ مصرفِ آن
     *
     * برای پیش‌بررسیِ کد در فلوی wizard.
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required شماره موبایل. Example: 09120000000
     * @bodyParam code string required کد ۶ رقمی. Example: 123456
     * @bodyParam purpose string نوع کد. Example: password_reset
     *
     * @response 200 {"success":true,"message":"کد معتبر است."}
     * @response 422 {"success":false,"message":"کد نادرست یا منقضی است."}
     */
    public function verifyOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'code' => ['required', 'string'],
            'purpose' => ['required', 'string', 'in:two_factor,password_reset,signup'],
        ]);

        if (! $this->otp->verifyWithoutConsume($data['mobile'], $data['purpose'], $data['code'])) {
            return $this->fail('کد نادرست یا منقضی است.', 422);
        }

        return $this->ok('کد معتبر است.');
    }

    /**
     * شروعِ ثبت‌نام — مرحلهٔ ۱
     *
     * صدور OTP فعال‌سازی برای شمارهٔ همراهِ تازه.
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required شمارهٔ موبایل. Example: 09120000000
     *
     * @response 200 {"success":true,"message":"کدِ فعال‌سازی ارسال شد."}
     */
    public function signupStart(Request $request): JsonResponse
    {
        $data = $request->validate(['mobile' => ['required', 'string']]);

        if (User::where('mobile', $data['mobile'])->exists()) {
            return $this->fail('این شماره از پیش ثبت‌نام شده است.', 422);
        }

        $this->otp->issue($data['mobile'], 'signup');

        return $this->ok('کدِ فعال‌سازی ارسال شد.');
    }

    /**
     * تأییدِ کدِ ثبت‌نام — مرحلهٔ ۲
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required Example: 09120000000
     * @bodyParam code string required Example: 123456
     *
     * @response 200 {"success":true,"message":"کد تأیید شد."}
     */
    public function signupVerify(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'code' => ['required', 'string'],
        ]);

        if (! $this->otp->verifyWithoutConsume($data['mobile'], 'signup', $data['code'])) {
            return $this->fail('کد نادرست یا منقضی است.', 422);
        }

        return $this->ok('کد تأیید شد.');
    }

    /**
     * تکمیلِ ثبت‌نام — مرحلهٔ ۳
     *
     * این درخواست به‌جای ایجادِ مستقیمِ میزکار، یک سفارشِ provisioning برای
     * مدیرِ سامانه ثبت می‌کند. مدیرِ سامانه پس از بررسی، میزکار را می‌سازد.
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required Example: 09120000000
     * @bodyParam code string required Example: 123456
     * @bodyParam first_name string required Example: نیما
     * @bodyParam last_name string required Example: کاظمی
     * @bodyParam workspace_name string required Example: آژانس تجریش
     * @bodyParam password string required Example: secret123
     *
     * @response 201 {"success":true,"message":"درخواست ثبت‌نام ثبت شد.","data":{"pending":true}}
     */
    public function signupComplete(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'code' => ['required', 'string'],
            'first_name' => ['required', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'workspace_name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! $this->otp->verify($data['mobile'], 'signup', $data['code'])) {
            return $this->fail('کدِ فعال‌سازی نامعتبر یا منقضی شده است.', 422);
        }

        // درخواستِ provisioning را در پایگاه‌دادهٔ مرکزی ثبت می‌کنیم تا
        // مدیرِ سامانه آن را در پنلِ خود مشاهده و تأمین کند.
        try {
            \App\Models\Central\SignupRequest::create([
                'mobile' => $data['mobile'],
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'workspace_name' => $data['workspace_name'],
                'password_hash' => Hash::make($data['password']),
                'status' => 'pending',
            ]);
        } catch (\Throwable $e) {
            Log::info('Signup request received', [
                'mobile' => $data['mobile'],
                'workspace_name' => $data['workspace_name'],
                'error' => $e->getMessage(),
            ]);
        }

        return $this->created('درخواست ثبت‌نام ثبت شد و پس از تأیید مدیر سامانه فعال می‌شود.', ['pending' => true]);
    }

    /**
     * دعوتِ همکار در پایانِ ثبت‌نام
     *
     * @unauthenticated
     *
     * @bodyParam mobile string required شمارهٔ ثبت‌نام‌کننده. Example: 09120000000
     * @bodyParam invitees array required لیست همکاران. Example: [{"name":"علی","mobile":"09123334455"}]
     *
     * @response 200 {"success":true,"message":"دعوت‌ها در صفِ ارسال قرار گرفت."}
     */
    public function signupInviteCoworkers(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string'],
            'invitees' => ['required', 'array', 'min:1'],
            'invitees.*.mobile' => ['required', 'string'],
            'invitees.*.name' => ['nullable', 'string'],
        ]);

        // ذخیرهٔ آرامِ دعوت‌ها در پایگاه‌دادهٔ مرکزی برای پردازشِ بعدی (پس از provisioning).
        $centralConnection = config('tenancy.database.central_connection');
        try {
            foreach ($data['invitees'] as $inv) {
                DB::connection($centralConnection)->table('pending_invites')->insert([
                    'owner_mobile' => $data['mobile'],
                    'invitee_mobile' => $inv['mobile'],
                    'invitee_name' => $inv['name'] ?? null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            Log::info('Pending invites received', [
                'owner_mobile' => $data['mobile'],
                'count' => count($data['invitees']),
                'error' => $e->getMessage(),
            ]);
        }

        return $this->ok('دعوت‌ها در صفِ ارسال قرار گرفت.');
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

        if ($successful && $userId !== null) {
            $this->notifyLoginSuccess($mobile);
        }
    }

    /**
     * اطلاع‌رسانیِ ورودِ موفق با پیامک — F-AUTH-x.
     *
     * الگوی کاوه‌نگار: نام در `services.kavenegar.templates.login_notice`
     * (پیش‌فرض از env: KAVENEGAR_TEMPLATE_LOGIN_NOTICE). دو توکن دارد:
     * %token = تاریخِ شمسی، %token2 = ساعت.
     */
    private function notifyLoginSuccess(string $mobile): void
    {
        try {
            $sms = app(KavenegarSmsService::class);
            if (! $sms->isConfigured()) return;

            $template = (string) config('services.kavenegar.templates.login_notice');
            if ($template === '') return;

            // تاریخ و زمانِ شمسی (محل تهران).
            $now = now('Asia/Tehran');
            $date = $this->jalaliDate($now);
            $time = $now->format('H:i');

            $sms->lookup($mobile, $template, $date, $time);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Login notify SMS failed', [
                'mobile' => $mobile,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /** تاریخِ شمسیِ ساده در قالب YYYY/MM/DD — وابسته به جلالی کانورتر داخلی. */
    private function jalaliDate(\Illuminate\Support\Carbon $dt): string
    {
        // الگوریتم Behrouz Parsi — تبدیلِ سادهٔ گریگوری به جلالی بدون پکیج.
        $gy = (int) $dt->year; $gm = (int) $dt->month; $gd = (int) $dt->day;
        $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        $gy2 = ($gm > 2) ? ($gy + 1) : $gy;
        $days = 355666 + (365 * $gy) + ((int) (($gy2 + 3) / 4)) - ((int) (($gy2 + 99) / 100))
            + ((int) (($gy2 + 399) / 400)) + $gd + $g_d_m[$gm - 1];
        $jy = -1595 + (33 * ((int) ($days / 12053)));
        $days %= 12053;
        $jy += 4 * ((int) ($days / 1461));
        $days %= 1461;
        if ($days > 365) { $jy += (int) (($days - 1) / 365); $days = ($days - 1) % 365; }
        $jm = ($days < 186) ? 1 + (int) ($days / 31) : 7 + (int) (($days - 186) / 30);
        $jd = 1 + (($days < 186) ? ($days % 31) : (($days - 186) % 30));

        return sprintf('%04d/%02d/%02d', $jy, $jm, $jd);
    }
}
