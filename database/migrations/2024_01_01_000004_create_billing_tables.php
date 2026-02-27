<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول‌های «صورت‌حساب» — پایگاه‌دادهٔ مرکزی.
 *
 * invoices : فاکتورهای صادرشده برای هر مستأجر بابت اشتراک.
 * payments : پرداخت‌های ثبت‌شده در برابرِ هر فاکتور (پرداخت جزئی هم ممکن است).
 *
 * مدل‌ها: App\Models\Central\{Invoice, Payment}.
 * روابط: Invoice belongsTo(Tenant) و belongsTo(Subscription)، hasMany(Payment)؛
 *        Payment belongsTo(Invoice).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- فاکتورها ----
        Schema::create('invoices', function (Blueprint $table) {
            $table->comment('فاکتورها — صورت‌حسابِ اشتراکِ هر مستأجر');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('tenant_id')->index()
                ->comment('مستأجرِ مرتبط — کلید خارجی به tenants');
            $table->foreignId('subscription_id')->nullable()->constrained('subscriptions')
                ->comment('اشتراکِ مرتبط — کلید خارجی به subscriptions');
            $table->string('number')->unique()->comment('شمارهٔ یکتای فاکتور');
            $table->decimal('amount', 14, 2)->comment('مبلغ کلِ فاکتور');
            $table->string('currency', 3)->default('IRR')->comment('واحد پول (ISO 4217)');
            $table->string('status')->default('issued')
                ->comment('وضعیت: draft | issued | paid | overdue | void');
            $table->date('issued_at')->comment('تاریخ صدور');
            $table->date('due_at')->nullable()->comment('مهلتِ پرداخت');
            $table->timestamp('paid_at')->nullable()->comment('زمان تسویهٔ کامل');

            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        });

        // ---- پرداخت‌ها ----
        Schema::create('payments', function (Blueprint $table) {
            $table->comment('پرداخت‌ها — تراکنش‌های ثبت‌شده در برابرِ هر فاکتور');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('invoice_id')->constrained('invoices')->cascadeOnDelete()
                ->comment('فاکتورِ مرتبط — کلید خارجی به invoices');
            $table->decimal('amount', 14, 2)->comment('مبلغِ این پرداخت');
            $table->string('method')->default('gateway')
                ->comment('روش پرداخت: gateway | card_transfer | manual');
            $table->string('reference')->nullable()
                ->comment('کدِ پیگیریِ تراکنش (مرجع درگاه/بانک)');
            $table->timestamp('paid_at')->comment('زمان انجام پرداخت');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('invoices');
    }
};
