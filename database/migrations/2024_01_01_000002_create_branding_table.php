<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول «برند» (سفیدبرچسب) — پایگاه‌دادهٔ مرکزی.
 *
 * پیکربندیِ ظاهرِ سفیدبرچسبِ هر مستأجر. عمداً در پایگاه‌دادهٔ مرکزی است
 * تا صفحاتِ پیش‌از‌ورود (ورود/خطا) پیش از boot شدنِ پایگاه‌دادهٔ مستأجر
 * هم بتوانند با برندِ درست رندر شوند.
 *
 * مدل مرتبط: App\Models\Central\Branding.
 * رابطه: belongsTo(Tenant) — یک‌به‌یک با هر مستأجر.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branding', function (Blueprint $table) {
            $table->comment('برند سفیدبرچسبِ هر مستأجر — لوگو، رنگ‌ها و هویت بصری');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('tenant_id')->unique()
                ->comment('مستأجرِ صاحبِ این برند — کلید خارجی یک‌به‌یک به tenants');
            $table->string('app_name')->nullable()
                ->comment('نام نمایشیِ اپلیکیشن برای این مستأجر');
            $table->string('logo_path')->nullable()->comment('مسیرِ فایلِ لوگو');
            $table->string('favicon_path')->nullable()->comment('مسیرِ فایلِ favicon');
            $table->string('primary_color', 9)->default('#2563eb')
                ->comment('رنگ اصلیِ رابط کاربری (HEX)');
            $table->string('accent_color', 9)->default('#7c3aed')
                ->comment('رنگ تأکیدِ رابط کاربری (HEX)');
            $table->string('login_background_path')->nullable()
                ->comment('مسیرِ تصویرِ پس‌زمینهٔ صفحهٔ ورود');
            $table->string('email_sender_name')->nullable()
                ->comment('نام فرستندهٔ ایمیل‌های خروجی');
            $table->boolean('show_powered_by')->default(true)
                ->comment('آیا نشانِ «قدرت‌گرفته از» نمایش داده شود؟ (در پلن‌های بالا قابل خاموش‌کردن)');
            $table->text('custom_css')->nullable()
                ->comment('CSS سفارشی — آینده‌نگری برای سفارشی‌سازیِ پیشرفته');

            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('branding');
    }
};
