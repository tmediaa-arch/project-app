<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول‌های «پشتیبانی» — پایگاه‌دادهٔ مرکزی.
 *
 * support_tickets  : صفِ تیکت‌های پشتیبانیِ مشتریان.
 * support_messages : رشتهٔ گفت‌وگوی هر تیکت میان کاربرِ مستأجر و اپراتور.
 *
 * مدل‌ها: App\Models\Central\{SupportTicket, SupportMessage}.
 * روابط: SupportTicket belongsTo(Tenant)، belongsTo(SystemAdmin) رسیدگی‌کننده،
 *        hasMany(SupportMessage)؛ SupportMessage belongsTo(SupportTicket).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- تیکت‌های پشتیبانی ----
        Schema::create('support_tickets', function (Blueprint $table) {
            $table->comment('تیکت‌های پشتیبانی — درخواست‌های مشتریان به اپراتورِ پلتفرم');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('tenant_id')->index()
                ->comment('مستأجرِ ثبت‌کنندهٔ تیکت — کلید خارجی به tenants');
            $table->unsignedBigInteger('opened_by_user_id')->nullable()
                ->comment('شناسهٔ کاربرِ مستأجر که تیکت را باز کرده (ارجاعِ ساده؛ کاربر در پایگاه‌دادهٔ مستأجر است)');
            $table->string('subject')->comment('موضوع تیکت');
            $table->string('priority')->default('normal')
                ->comment('اولویت: low | normal | high');
            $table->string('status')->default('open')
                ->comment('وضعیت: open | pending | closed');
            $table->foreignId('assigned_admin_id')->nullable()->constrained('system_admins')
                ->comment('اپراتورِ رسیدگی‌کننده — کلید خارجی به system_admins');
            $table->timestamp('closed_at')->nullable()->comment('زمان بسته‌شدنِ تیکت');

            $table->timestamps();
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        });

        // ---- پیام‌های تیکت ----
        Schema::create('support_messages', function (Blueprint $table) {
            $table->comment('پیام‌های تیکت — رشتهٔ گفت‌وگوی هر تیکت پشتیبانی');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('support_ticket_id')->constrained('support_tickets')->cascadeOnDelete()
                ->comment('تیکتِ مرتبط — کلید خارجی به support_tickets');
            $table->string('author_type')
                ->comment('نوع نویسنده: tenant_user (کاربرِ مستأجر) | system_admin (اپراتور)');
            $table->unsignedBigInteger('author_id')
                ->comment('شناسهٔ نویسنده — بسته به author_type به کاربرِ مستأجر یا اپراتور اشاره دارد');
            $table->text('body')->comment('متنِ پیام');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('support_messages');
        Schema::dropIfExists('support_tickets');
    }
};
