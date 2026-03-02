<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول «دامنه‌ها» — پایگاه‌دادهٔ مرکزی.
 *
 * نگاشتِ میزبانِ HTTP درخواست به یک مستأجر. Middleware شناساییِ Stancl
 * با این جدول، مستأجر را تشخیص و اتصال پایگاه‌داده را سوییچ می‌کند.
 *
 * مدل مرتبط: App\Models\Central\Domain (وارثِ مدل Stancl).
 * رابطه: belongsTo(Tenant). هر مستأجر می‌تواند چند دامنه داشته باشد.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domains', function (Blueprint $table) {
            $table->comment('دامنه‌ها — نگاشتِ زیردامنه/دامنهٔ سفارشی به مستأجر');

            $table->increments('id')->comment('شناسهٔ یکتا');
            $table->string('domain', 255)->unique()
                ->comment('میزبانِ کامل — مثلاً acme.example.com (زیردامنه) یا panel.acme.com (سفارشی)');
            $table->string('tenant_id')
                ->comment('مستأجرِ مالکِ این دامنه — کلید خارجی به tenants');
            $table->string('type')->default('subdomain')
                ->comment('نوع دامنه: subdomain (زیردامنهٔ پلتفرم) | custom (دامنهٔ سفارشیِ مشتری)');
            $table->boolean('is_primary')->default(false)
                ->comment('آیا دامنهٔ اصلی/متعارفِ مستأجر است؟');
            $table->string('verification_status')->default('verified')
                ->comment('وضعیت تأیید: pending | verified | failed — زیردامنه‌ها مستقیماً verified هستند');
            $table->timestamp('verified_at')->nullable()
                ->comment('زمان تأیید DNS و صدور گواهی TLS برای دامنهٔ سفارشی');
            $table->string('verification_token')->nullable()
                ->comment('توکنِ تأییدِ مالکیت — مقدارِ رکوردِ TXT که مشتری باید در DNS بسازد');
            $table->timestamp('verification_checked_at')->nullable()
                ->comment('زمان آخرین بررسیِ خودکارِ رکوردِ DNS');

            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('tenants')
                ->onUpdate('cascade')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domains');
    }
};
