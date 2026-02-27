<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول «لاگ ممیزیِ پلتفرم» — پایگاه‌دادهٔ مرکزی.
 *
 * هر دسترسیِ اپراتور به دادهٔ یک مشتری و هر ورودِ به‌جای مشتری
 * (impersonation) در این جدول ثبت می‌شود.
 *
 * مدل مرتبط: App\Models\Central\PlatformAuditLog.
 * روابط: belongsTo(SystemAdmin)، belongsTo(Tenant).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_audit_logs', function (Blueprint $table) {
            $table->comment('لاگ ممیزیِ پلتفرم — ثبتِ دسترسی اپراتور به دادهٔ مشتری و impersonation');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('system_admin_id')->constrained('system_admins')
                ->comment('اپراتورِ انجام‌دهندهٔ اقدام — کلید خارجی به system_admins');
            $table->string('tenant_id')->nullable()->index()
                ->comment('مستأجرِ هدف — کلید خارجی به tenants');
            $table->string('action')
                ->comment('نوع اقدام: viewed_data | impersonated | suspended_tenant | ...');
            $table->string('subject_type')->nullable()
                ->comment('نوعِ موجودیتِ هدف (در صورت وجود)');
            $table->unsignedBigInteger('subject_id')->nullable()
                ->comment('شناسهٔ موجودیتِ هدف (در صورت وجود)');
            $table->text('reason')->nullable()->comment('دلیلِ ثبت‌شده برای اقدام');
            $table->string('ip_address', 45)->nullable()->comment('نشانیِ IP اپراتور');
            $table->json('metadata')->nullable()->comment('دادهٔ زمینه‌ایِ اضافی (JSON)');
            $table->timestamp('created_at')->comment('زمان رخدادِ اقدام');

            $table->foreign('tenant_id')->references('id')->on('tenants')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_audit_logs');
    }
};
