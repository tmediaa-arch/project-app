<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول هویت و میزکار — پایگاه‌دادهٔ مستأجر.
 *
 * organizational_positions : سمت‌های سازمانیِ قابلِ تخصیص به کاربران.
 * users                    : کارمندانِ این میزکار (کاربران سراسری نیستند).
 * workspace_profile        : ردیفِ تک‌نمونه‌ایِ تنظیماتِ سطح‌سازمانِ میزکار.
 * invitations              : دعوت‌های عضوگیری با شماره موبایل.
 * activation_codes         : کدهای یک‌بارمصرف (OTP) برای ورود/بازیابی/دعوت.
 * login_audits             : سابقهٔ ورودِ موفق و ناموفق.
 * user_substitutions       : عملیاتِ جانشینی/تحویلِ کارِ کاربران.
 * permission_grants        : مجوزهای ریزدانهٔ هر کاربر (مستقل از نقشِ درشت).
 *
 * مدل‌ها: App\Models\Tenant\{OrganizationalPosition, User, WorkspaceProfile,
 *         Invitation, ActivationCode, LoginAudit, UserSubstitution,
 *         PermissionGrant}.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- سمت‌های سازمانی ----
        Schema::create('organizational_positions', function (Blueprint $table) {
            $table->comment('سمت‌های سازمانی — عناوین شغلیِ قابلِ تخصیص به کاربران');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('title')->comment('عنوان سمت (مثلاً مدیر فروش)');
            $table->timestamps();
        });

        // ---- کاربران ----
        Schema::create('users', function (Blueprint $table) {
            $table->comment('کاربران — کارمندانِ این میزکار؛ رابطه: belongsTo(OrganizationalPosition)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('mobile')->unique()
                ->comment('شماره موبایل — شناسهٔ ورود؛ درون این میزکار یکتاست');
            $table->string('first_name')->comment('نام');
            $table->string('last_name')->comment('نام خانوادگی');
            $table->string('password')->comment('درهم‌سازیِ رمز عبور');
            $table->string('email')->nullable()
                ->comment('ایمیلِ اعلان — راهکارِ جایگزینِ push در iOS');
            $table->timestamp('email_verified_at')->nullable()->comment('زمان تأیید ایمیل');
            $table->boolean('two_factor_enabled')->default(false)
                ->comment('فعال‌بودنِ احراز دومرحله‌ای پیامکی');
            $table->string('two_factor_secret')->nullable()->comment('کلیدِ محرمانهٔ 2FA');
            $table->date('birthday')->nullable()
                ->comment('تاریخ تولد — داشبورد در روز تولد تغییر می‌کند');
            $table->string('role')->default('member')
                ->comment('نقشِ درشت در میزکار: owner | admin | member | guest');
            $table->foreignId('organizational_position_id')->nullable()
                ->constrained('organizational_positions')->nullOnDelete()
                ->comment('سمتِ سازمانی — کلید خارجی به organizational_positions');
            $table->string('status')->default('active')
                ->comment('وضعیت عضویت: active | removed — عضوِ حذف‌شده مشارکت‌هایش حفظ می‌شود');
            $table->boolean('activity_hidden')->default(false)
                ->comment('پنهان‌بودنِ فعالیت در مانیتورینگ تیم');
            $table->string('avatar_path')->nullable()->comment('مسیرِ فایلِ عکس پروفایل');
            $table->string('background_preference')->nullable()
                ->comment('ترجیحِ تصویرِ پس‌زمینهٔ میزکار (شخصیِ هر کاربر)');
            $table->boolean('background_shuffle')->default(false)
                ->comment('چرخشِ تصادفیِ تصویرِ پس‌زمینه');
            $table->string('presence_status')->default('offline')
                ->comment('وضعیتِ حضور: online | away | busy | offline');
            $table->string('status_message')->nullable()->comment('پیامِ وضعیتِ کاربر');
            $table->timestamp('last_seen_at')->nullable()->comment('زمان آخرین حضورِ آنلاین');
            $table->timestamp('removed_at')->nullable()->comment('زمان حذفِ عضو از میزکار');
            $table->rememberToken();
            $table->timestamps();
        });

        // ---- مشخصاتِ میزکار (تک‌نمونه‌ای) ----
        Schema::create('workspace_profile', function (Blueprint $table) {
            $table->comment('مشخصاتِ میزکار — ردیفِ تک‌نمونه‌ایِ تنظیماتِ سطح‌سازمان');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('display_name')->comment('نام نمایشیِ میزکار/سازمان');
            $table->foreignId('owner_user_id')->constrained('users')
                ->comment('مالکِ میزکار — کلید خارجی به users؛ مالکیت قابلِ انتقال است');
            $table->string('default_background')->nullable()
                ->comment('تصویرِ پس‌زمینهٔ پیش‌فرضِ میزکار');
            $table->json('settings')->nullable()
                ->comment('تنظیماتِ شش‌بخشیِ میزکار به‌صورت JSON — آینده‌نگری بدونِ مهاجرت');
            $table->timestamps();
        });

        // ---- دعوت‌ها ----
        Schema::create('invitations', function (Blueprint $table) {
            $table->comment('دعوت‌ها — دعوت عضوگیری با شماره موبایل و پیامک');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('mobile')->comment('شماره موبایلِ دعوت‌شونده');
            $table->string('type')->default('member')
                ->comment('نوع دعوت: member (عضو عادی) | guest (کاربر مهمان)');
            $table->string('status')->default('pending')
                ->comment('وضعیت: pending | accepted | revoked | expired');
            $table->string('token')->unique()->comment('توکنِ یکتای لینکِ دعوت');
            $table->foreignId('invited_by_user_id')->constrained('users')
                ->comment('دعوت‌کننده — کلید خارجی به users');
            $table->foreignId('accepted_user_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('کاربرِ ساخته‌شده پس از پذیرشِ دعوت — کلید خارجی به users');
            $table->timestamp('expires_at')->nullable()->comment('زمان انقضای دعوت');
            $table->timestamps();
        });

        // ---- کدهای فعال‌سازی (OTP) ----
        Schema::create('activation_codes', function (Blueprint $table) {
            $table->comment('کدهای فعال‌سازی — کدهای یک‌بارمصرفِ پیامکی (OTP)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('mobile')->index()->comment('شماره موبایلِ گیرندهٔ کد');
            $table->string('code_hash')->comment('درهم‌سازیِ کدِ OTP');
            $table->string('purpose')
                ->comment('کاربرد: login_2fa | password_reset | invitation');
            $table->timestamp('expires_at')->comment('زمان انقضای کد');
            $table->timestamp('consumed_at')->nullable()->comment('زمان مصرفِ کد');
            $table->unsignedTinyInteger('attempts')->default(0)
                ->comment('تعدادِ تلاش‌های ناموفقِ واردکردنِ کد');
            $table->timestamps();
        });

        // ---- سابقهٔ ورود ----
        Schema::create('login_audits', function (Blueprint $table) {
            $table->comment('سابقهٔ ورود — ثبتِ ورودهای موفق و ناموفق');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('کاربرِ مرتبط — کلید خارجی به users (در ورودِ ناموفق ممکن است خالی باشد)');
            $table->string('mobile_attempted')->comment('شماره موبایلِ واردشده هنگام تلاش');
            $table->string('ip_address', 45)->nullable()->comment('نشانیِ IP');
            $table->text('user_agent')->nullable()->comment('عاملِ کاربر (مرورگر/دستگاه)');
            $table->boolean('successful')->comment('آیا ورود موفق بود؟');
            $table->timestamp('created_at')->comment('زمان تلاشِ ورود');
        });

        // ---- جانشینیِ کاربر ----
        Schema::create('user_substitutions', function (Blueprint $table) {
            $table->comment('جانشینیِ کاربر — جایگزینیِ یک کاربر با کاربرِ دیگر برای تحویلِ کار');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('from_user_id')->constrained('users')
                ->comment('کاربرِ مبدأ (تحویل‌دهنده) — کلید خارجی به users');
            $table->foreignId('to_user_id')->constrained('users')
                ->comment('کاربرِ مقصد (جانشین) — کلید خارجی به users');
            $table->boolean('scope_tasks')->default(false)
                ->comment('آیا وظایف/پروژه‌ها منتقل شوند؟');
            $table->boolean('scope_chats')->default(false)
                ->comment('آیا گروه‌های گفتگو منتقل شوند؟');
            $table->boolean('scope_customer_files')->default(false)
                ->comment('آیا پرونده‌های مشتری منتقل شوند؟');
            $table->foreignId('performed_by_user_id')->constrained('users')
                ->comment('انجام‌دهندهٔ عملیاتِ جانشینی — کلید خارجی به users');
            $table->timestamp('performed_at')->comment('زمان انجامِ جانشینی');
            $table->timestamps();
        });

        // ---- اعطای مجوزهای ریزدانه ----
        Schema::create('permission_grants', function (Blueprint $table) {
            $table->comment('اعطای مجوز ریز — مجوزهای ریزدانهٔ مستقل از نقشِ درشتِ کاربر');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ دارندهٔ مجوز — کلید خارجی به users');
            $table->string('permission_key')
                ->comment('کلیدِ مجوز: secretariat | crm | monitoring | create_channel | ...');
            $table->foreignId('granted_by_user_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('اعطاکنندهٔ مجوز — کلید خارجی به users');
            $table->timestamps();

            $table->unique(['user_id', 'permission_key']);
        });

        // ---- جدول‌های زیرساختیِ احراز هویتِ میزکار ----
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->comment('توکن‌های بازیابیِ رمزِ کاربرانِ میزکار');

            $table->string('email')->primary()->comment('شناسهٔ درخواست‌کننده');
            $table->string('token')->comment('توکنِ یک‌بارمصرفِ بازیابی');
            $table->timestamp('created_at')->nullable()->comment('زمان صدور');
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->comment('نشست‌های فعالِ کاربرانِ میزکار — مبنای مدیریتِ نشست');

            $table->string('id')->primary()->comment('شناسهٔ نشست');
            $table->foreignId('user_id')->nullable()->index()
                ->comment('کاربرِ صاحبِ نشست');
            $table->string('ip_address', 45)->nullable()->comment('نشانیِ IP');
            $table->text('user_agent')->nullable()->comment('عاملِ کاربر');
            $table->longText('payload')->comment('دادهٔ سریالایزشدهٔ نشست');
            $table->integer('last_activity')->index()->comment('زمان آخرین فعالیت (Unix)');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('permission_grants');
        Schema::dropIfExists('user_substitutions');
        Schema::dropIfExists('login_audits');
        Schema::dropIfExists('activation_codes');
        Schema::dropIfExists('invitations');
        Schema::dropIfExists('workspace_profile');
        Schema::dropIfExists('users');
        Schema::dropIfExists('organizational_positions');
    }
};
