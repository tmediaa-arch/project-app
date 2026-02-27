<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول‌های «پلن، اشتراک و تغییر پلن» — پایگاه‌دادهٔ مرکزی.
 *
 * plans          : تعریفِ بسته‌های اشتراک — هر پلن، هم پیکربندیِ ویژگی‌ها
 *                  (feature_flags) و هم اطلاعات مالی را در خود دارد.
 * subscriptions  : نمونهٔ خریداری‌شده و فعالِ یک پلن برای یک مستأجر (همان «لایسنس»).
 * plan_changes   : تاریخچهٔ ممیزیِ تغییرِ پلن — فقط ارتقا (downgrade ممنوع).
 *
 * مدل‌ها: App\Models\Central\{Plan, Subscription, PlanChange}.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- پلن‌ها ----
        Schema::create('plans', function (Blueprint $table) {
            $table->comment('پلن‌ها — تعریفِ بسته‌های اشتراک (ویژگی‌ها + اطلاعات مالی)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('name')->comment('نام پلن (مثلاً پایه، تجاری، پیشرفته)');
            $table->string('slug')->unique()->comment('شناسهٔ کوتاه و یکتای پلن');
            $table->unsignedSmallInteger('tier')
                ->comment('رتبهٔ عددیِ صعودی — معیارِ ارتقا؛ پلن بالاتر tier بزرگ‌تری دارد');
            $table->text('description')->nullable()->comment('توضیحِ پلن');
            $table->decimal('price', 14, 2)->default(0)->comment('قیمت در هر دورهٔ صورت‌حساب');
            $table->string('currency', 3)->default('IRR')->comment('واحد پول (ISO 4217)');
            $table->string('billing_cycle')->default('monthly')
                ->comment('دورهٔ صورت‌حساب: monthly | yearly');
            $table->unsignedInteger('user_limit')->default(5)
                ->comment('سقفِ تعداد کاربرانِ مجاز برای میزکار');
            $table->unsignedBigInteger('storage_quota_bytes')->default(1073741824)
                ->comment('سهمیهٔ ذخیره‌سازی (بایت) — پیش‌فرض ۱ گیگابایت');
            $table->json('feature_flags')->nullable()
                ->comment('نگاشتِ JSON ویژگی‌های دروازه‌بندی‌شده: {gantt, secretariat, crm_finance, online_meeting, guests, white_label, custom_domain, ...}');
            $table->boolean('is_active')->default(true)
                ->comment('آیا پلن برای تخصیصِ جدید فعال است؟');
            $table->boolean('is_public')->default(true)
                ->comment('آیا پلن در فهرستِ عمومیِ پلن‌ها دیده می‌شود؟');

            $table->timestamps();
        });

        // ---- اشتراک‌ها (لایسنس) ----
        Schema::create('subscriptions', function (Blueprint $table) {
            $table->comment('اشتراک‌ها — نمونهٔ فعالِ پلنِ خریداری‌شده برای هر مستأجر (لایسنس)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('tenant_id')->index()
                ->comment('مستأجرِ صاحبِ اشتراک — کلید خارجی به tenants');
            $table->foreignId('plan_id')->constrained('plans')
                ->comment('پلنِ خریداری‌شده — کلید خارجی به plans');
            $table->string('license_key')->unique()->comment('کلیدِ یکتای لایسنس');
            $table->string('status')->default('active')
                ->comment('وضعیت: active | expired | suspended | cancelled');
            $table->date('starts_at')->comment('تاریخ شروعِ اعتبار');
            $table->date('expires_at')->nullable()->comment('تاریخ پایانِ اعتبار');
            $table->timestamp('cancelled_at')->nullable()->comment('زمان لغو (در صورت لغو)');

            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        });

        // ---- تاریخچهٔ تغییر پلن ----
        Schema::create('plan_changes', function (Blueprint $table) {
            $table->comment('تاریخچهٔ تغییر پلن — ممیزیِ ارتقاها (تنزل پلن مجاز نیست)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('tenant_id')->index()
                ->comment('مستأجرِ مرتبط — کلید خارجی به tenants');
            $table->foreignId('from_plan_id')->nullable()->constrained('plans')
                ->comment('پلنِ پیشین — کلید خارجی به plans (در تخصیصِ اولیه خالی است)');
            $table->foreignId('to_plan_id')->constrained('plans')
                ->comment('پلنِ جدید — کلید خارجی به plans');
            $table->string('change_type')
                ->comment('نوع تغییر: initial | upgrade | renewal — هرگز downgrade نمی‌شود');
            $table->foreignId('system_admin_id')->nullable()->constrained('system_admins')
                ->comment('اپراتورِ اعمال‌کنندهٔ تغییر — کلید خارجی به system_admins');
            $table->text('note')->nullable()->comment('یادداشتِ تغییر');
            $table->timestamp('changed_at')->comment('زمان اعمالِ تغییر');

            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plan_changes');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
    }
};
