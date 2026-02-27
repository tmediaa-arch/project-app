<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول CRM (پروندهٔ مشتریان) — پایگاه‌دادهٔ مستأجر.
 *
 * customer_files        : پروندهٔ هر مشتری.
 * customer_file_members : جدولِ واسطِ کاربر ↔ پرونده (اعضای پرونده).
 * phone_numbers         : شماره تلفن‌های یک پرونده (با برچسبِ تلفن).
 * representatives       : نمایندگان/مخاطبانِ سازمانِ مشتری.
 * call_reports          : گزارش‌های تماس روی یک پرونده.
 * sales_opportunities   : فرصت‌های فروش (نسخهٔ پیشرفته).
 * financial_documents   : اسنادِ مالیِ پرونده (نسخهٔ پیشرفته).
 *
 * مدل‌ها: App\Models\Tenant\{CustomerFile, PhoneNumber, Representative,
 *         CallReport, SalesOpportunity, FinancialDocument}.
 * رابطه: گروهِ گفتگوی مشتری یک Conversation با type=customer_group است
 *        که customer_file_id آن پر شده — هیچ ستونی روی customer_files لازم نیست.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- پرونده‌های مشتری ----
        Schema::create('customer_files', function (Blueprint $table) {
            $table->comment('پرونده‌های مشتری — رکوردِ CRM به‌ازای هر مشتری');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('customer_name')->comment('نام مشتری');
            $table->string('business_name')->nullable()->comment('نام تجاری/سازمانِ مشتری');
            $table->string('photo_path')->nullable()->comment('مسیرِ عکسِ پرونده');
            $table->string('address')->nullable()->comment('آدرس');
            $table->string('postal_code')->nullable()->comment('کد پستی');
            $table->string('website')->nullable()->comment('وب‌سایت');
            $table->string('email')->nullable()->comment('ایمیل');
            $table->string('fax')->nullable()->comment('فکس');
            $table->string('economic_code')->nullable()->comment('کد اقتصادی');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->string('status')->default('active')
                ->comment('وضعیت: active | archived — «حذف» در این ماژول یک آرشیو/حذف‌نرم است');
            $table->foreignId('creator_id')->constrained('users')
                ->comment('سازندهٔ پرونده — کلید خارجی به users');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم با امکانِ بازیابی');
        });

        // ---- اعضای پرونده (واسط کاربر ↔ پرونده) ----
        Schema::create('customer_file_members', function (Blueprint $table) {
            $table->comment('اعضای پرونده — جدولِ واسطِ کاربر ↔ پروندهٔ مشتری');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('customer_file_id')->constrained('customer_files')->cascadeOnDelete()
                ->comment('پروندهٔ مرتبط — کلید خارجی به customer_files');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ عضو — کلید خارجی به users');
            $table->string('role')->default('member')->comment('نقش در پرونده');
            $table->timestamp('joined_at')->nullable()->comment('زمان عضویت');
            $table->timestamps();

            $table->unique(['customer_file_id', 'user_id']);
        });

        // ---- شماره تلفن‌ها ----
        Schema::create('phone_numbers', function (Blueprint $table) {
            $table->comment('شماره تلفن‌ها — تلفن‌های یک پروندهٔ مشتری');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('customer_file_id')->constrained('customer_files')->cascadeOnDelete()
                ->comment('پروندهٔ مرتبط — کلید خارجی به customer_files');
            $table->string('number')->comment('شماره تلفن');
            $table->string('label')->nullable()->comment('برچسبِ تلفن (مثلاً دفتر، همراه)');
            $table->timestamps();
        });

        // ---- نمایندگان ----
        Schema::create('representatives', function (Blueprint $table) {
            $table->comment('نمایندگان — مخاطبانِ سازمانِ مشتری');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('customer_file_id')->constrained('customer_files')->cascadeOnDelete()
                ->comment('پروندهٔ مرتبط — کلید خارجی به customer_files');
            $table->string('name')->comment('نامِ نماینده');
            $table->string('phone')->nullable()->comment('تلفنِ نماینده');
            $table->string('role')->nullable()->comment('سمتِ نماینده');
            $table->string('email')->nullable()->comment('ایمیلِ نماینده');
            $table->timestamps();
        });

        // ---- گزارش‌های تماس ----
        Schema::create('call_reports', function (Blueprint $table) {
            $table->comment('گزارش‌های تماس — ثبتِ تماس‌های هر پرونده');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('customer_file_id')->constrained('customer_files')->cascadeOnDelete()
                ->comment('پروندهٔ مرتبط — کلید خارجی به customer_files');
            $table->foreignId('author_id')->constrained('users')
                ->comment('ثبت‌کنندهٔ گزارش — کلید خارجی به users');
            $table->string('direction')->comment('جهتِ تماس: inbound (ورودی) | outbound (خروجی)');
            $table->text('body')->comment('شرحِ تماس');
            $table->timestamp('called_at')->comment('زمان تماس');
            $table->timestamps();
        });

        // ---- فرصت‌های فروش ----
        Schema::create('sales_opportunities', function (Blueprint $table) {
            $table->comment('فرصت‌های فروش — رکوردِ درآمدِ پیش‌بینی‌شده (نسخهٔ پیشرفته)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('customer_file_id')->constrained('customer_files')->cascadeOnDelete()
                ->comment('پروندهٔ مرتبط — کلید خارجی به customer_files');
            $table->foreignId('owner_id')->constrained('users')
                ->comment('فردِ مسئولِ فرصت — کلید خارجی به users');
            $table->string('title')->comment('عنوانِ فرصت');
            $table->decimal('value', 14, 2)->default(0)->comment('ارزشِ اسمیِ فرصت');
            $table->unsignedTinyInteger('probability')->default(0)
                ->comment('احتمالِ موفقیت (۰ تا ۱۰۰) — ارزشِ وزنی = value × probability ÷ ۱۰۰');
            $table->string('success_stage')->nullable()->comment('سطح/مرحلهٔ موفقیت');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم');
        });

        // ---- اسناد مالی ----
        Schema::create('financial_documents', function (Blueprint $table) {
            $table->comment('اسناد مالی — اسنادِ دریافتی/پرداختیِ پرونده (نسخهٔ پیشرفته)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('customer_file_id')->constrained('customer_files')->cascadeOnDelete()
                ->comment('پروندهٔ مرتبط — کلید خارجی به customer_files');
            $table->decimal('amount', 14, 2)->comment('مبلغِ سند');
            $table->string('direction')->comment('جهت: inbound (دریافتی) | outbound (پرداختی)');
            $table->string('instrument_type')
                ->comment('نوعِ ابزار: cash (نقد) | cheque (چک) | probable (احتمالی) | cancellation (ابطال)');
            $table->string('settlement_status')->default('probable')
                ->comment('وضعیتِ تسویه: definite (قطعی) | probable (محتمل) | overdue (معوق)');
            $table->date('document_date')->comment('تاریخِ سند');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_documents');
        Schema::dropIfExists('sales_opportunities');
        Schema::dropIfExists('call_reports');
        Schema::dropIfExists('representatives');
        Schema::dropIfExists('phone_numbers');
        Schema::dropIfExists('customer_file_members');
        Schema::dropIfExists('customer_files');
    }
};
