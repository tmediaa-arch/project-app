<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول‌های «اپراتورهای پلتفرم» — پایگاه‌دادهٔ مرکزی.
 *
 * system_admins: اپراتورهای SaaS که پنل مدیر سامانه را اداره می‌کنند.
 * این کاربران کاملاً از کاربرانِ مستأجر جدا هستند (guard مجزا).
 *
 * مدل مرتبط: App\Models\Central\SystemAdmin.
 * روابط: hasMany(SupportTicket) به‌عنوان رسیدگی‌کننده،
 *        hasMany(PlatformAuditLog)، hasMany(PlanChange).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_admins', function (Blueprint $table) {
            $table->comment('اپراتورهای پلتفرم — کاربرانِ پنل مدیر سامانه');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('name')->comment('نام و نام خانوادگیِ اپراتور');
            $table->string('email')->unique()->comment('ایمیل — شناسهٔ ورود');
            $table->string('password')->comment('درهم‌سازیِ رمز عبور');
            $table->string('role')->default('support')
                ->comment('نقش داخلی: super_admin | support | billing | read_only');
            $table->boolean('is_active')->default(true)
                ->comment('آیا اکانت اپراتور فعال است؟');
            $table->boolean('two_factor_enabled')->default(false)
                ->comment('فعال‌بودن احراز دومرحله‌ای');
            $table->string('two_factor_secret')->nullable()
                ->comment('کلید محرمانهٔ 2FA (در صورت فعال‌بودن)');
            $table->timestamp('last_login_at')->nullable()
                ->comment('زمان آخرین ورود موفق');
            $table->rememberToken();
            $table->timestamps();
        });

        // جدول استاندارد بازیابی رمز — مخصوصِ اپراتورهای پنل مرکزی.
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->comment('توکن‌های بازیابی رمزِ اپراتورهای پلتفرم');

            $table->string('email')->primary()->comment('ایمیلِ درخواست‌کننده');
            $table->string('token')->comment('توکنِ یک‌بارمصرفِ بازیابی');
            $table->timestamp('created_at')->nullable()->comment('زمان صدور توکن');
        });

        // جدول نشست‌ها — برای احراز هویتِ کوکی‌محورِ SPAِ پنل مرکزی.
        Schema::create('sessions', function (Blueprint $table) {
            $table->comment('نشست‌های فعالِ پنل مدیر سامانه');

            $table->string('id')->primary()->comment('شناسهٔ نشست');
            $table->foreignId('user_id')->nullable()->index()
                ->comment('اپراتورِ صاحبِ نشست (در صورت احرازشده‌بودن)');
            $table->string('ip_address', 45)->nullable()->comment('نشانیِ IP');
            $table->text('user_agent')->nullable()->comment('عامل کاربر (مرورگر/دستگاه)');
            $table->longText('payload')->comment('دادهٔ سریالایزشدهٔ نشست');
            $table->integer('last_activity')->index()->comment('زمان آخرین فعالیت (Unix)');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('system_admins');
    }
};
