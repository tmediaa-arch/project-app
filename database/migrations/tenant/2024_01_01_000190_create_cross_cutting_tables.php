<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول قابلیت‌های عرضی — پایگاه‌دادهٔ مستأجر.
 *
 * این جدول‌ها به‌صورت چندریختی (polymorphic) به چند ماژول متصل می‌شوند؛
 * افزودنِ ماژولِ جدید در آینده نیازمندِ تغییرِ اسکیمـا نیست (آینده‌نگری).
 *
 * labels        : برچسب‌ها (با فضای‌نامِ scope برای CRM و یادداشت).
 * labelables    : واسطِ چندریختیِ برچسب ↔ هر موجودیت.
 * attachments   : ضمیمه‌های چندریختی (هر نوع فایل).
 * mentions      : منشن‌های چندریختی (چت/وظیفه/گزارش).
 * bookmarks     : نشان‌شده‌های چندریختیِ هر کاربر.
 * pins          : پین‌های چندریختیِ هر کاربر (سقفِ ۳ در لایهٔ سرویس).
 * activity_logs : لاگ ممیزیِ چندریختی (سابقهٔ وظیفه، تنظیماتِ پروژه، پرونده، صورتجلسه).
 * import_jobs   : کارهای ورودِ داده (ترلو/اکسل/CSV).
 * presence_logs : سابقهٔ حضورِ آنلاینِ کاربران.
 * notifications : اعلان‌های استانداردِ Laravel.
 *
 * مدل‌ها: App\Models\Tenant\{Label, Attachment, Mention, Bookmark, Pin,
 *         ActivityLog, ImportJob, PresenceLog}.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- برچسب‌ها ----
        Schema::create('labels', function (Blueprint $table) {
            $table->comment('برچسب‌ها — تگِ رنگ + عنوان؛ چندریختی');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('name')->comment('عنوانِ برچسب');
            $table->string('color', 9)->default('#64748b')->comment('رنگِ برچسب (HEX)');
            $table->string('scope')->default('general')
                ->comment('فضای‌نام: general | customer_file | sales_opportunity | financial_document | note');
            $table->foreignId('owner_id')->nullable()->constrained('users')->cascadeOnDelete()
                ->comment('مالک — فقط برای برچسب‌های یادداشت پر می‌شود (برچسبِ یادداشت per-user است)');
            $table->timestamps();
        });

        // ---- واسطِ چندریختیِ برچسب ----
        Schema::create('labelables', function (Blueprint $table) {
            $table->comment('واسطِ برچسب — اتصالِ چندریختیِ برچسب به هر موجودیت (وظیفه، نامه، یادداشت، پرونده، ...)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('label_id')->constrained('labels')->cascadeOnDelete()
                ->comment('برچسبِ مرتبط — کلید خارجی به labels');
            $table->string('labelable_type')->comment('نوعِ موجودیتِ برچسب‌خورده (نام مدل)');
            $table->unsignedBigInteger('labelable_id')->comment('شناسهٔ موجودیتِ برچسب‌خورده');
            $table->timestamps();

            $table->index(['labelable_type', 'labelable_id']);
            $table->unique(['label_id', 'labelable_type', 'labelable_id'], 'labelable_unique');
        });

        // ---- ضمیمه‌ها ----
        Schema::create('attachments', function (Blueprint $table) {
            $table->comment('ضمیمه‌ها — فایل‌های چندریختیِ متصل به پیام/وظیفه/نامه/یادداشت/...');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('attachable_type')->comment('نوعِ موجودیتِ صاحبِ ضمیمه (نام مدل)');
            $table->unsignedBigInteger('attachable_id')->comment('شناسهٔ موجودیتِ صاحبِ ضمیمه');
            $table->foreignId('uploader_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('آپلودکننده — کلید خارجی به users');
            $table->string('disk')->default('public')->comment('دیسکِ ذخیره‌سازی');
            $table->string('path')->comment('مسیرِ فایل روی دیسک');
            $table->string('original_name')->comment('نامِ اصلیِ فایل');
            $table->string('mime_type')->nullable()->comment('نوعِ MIME فایل');
            $table->unsignedBigInteger('size_bytes')->default(0)->comment('حجمِ فایل (بایت)');
            $table->string('caption')->nullable()->comment('کپشنِ تصویر/فایل');
            $table->boolean('is_followup_task')->default(false)
                ->comment('آیا این ضمیمه خود یک وظیفهٔ پیگیری است؟ (F-LET-1)');
            $table->foreignId('linked_task_id')->nullable()->constrained('tasks')->nullOnDelete()
                ->comment('وظیفهٔ پیگیریِ متصل — کلید خارجی به tasks');
            $table->timestamps();

            $table->index(['attachable_type', 'attachable_id']);
        });

        // ---- منشن‌ها ----
        Schema::create('mentions', function (Blueprint $table) {
            $table->comment('منشن‌ها — منشنِ چندریختیِ کاربران در پیام/وظیفه/گزارش');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('mentionable_type')->comment('نوعِ موجودیتِ حاویِ منشن (نام مدل)');
            $table->unsignedBigInteger('mentionable_id')->comment('شناسهٔ موجودیتِ حاویِ منشن');
            $table->foreignId('mentioned_user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ منشن‌شده — کلید خارجی به users');
            $table->foreignId('mentioned_by_user_id')->constrained('users')->cascadeOnDelete()
                ->comment('منشن‌کننده — کلید خارجی به users');
            $table->timestamp('seen_at')->nullable()
                ->comment('زمان دیده‌شدن — قابلِ بازنشانی به دیده‌نشده (F-ASST-2)');
            $table->timestamp('created_at')->nullable()->comment('زمان ایجادِ منشن');

            $table->index(['mentionable_type', 'mentionable_id']);
            $table->index('mentioned_user_id');
        });

        // ---- نشان‌شده‌ها ----
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->comment('نشان‌شده‌ها — واسطِ چندریختیِ کاربر ↔ هر موجودیت (وظیفه/نامه/پیام)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ صاحبِ نشان — کلید خارجی به users');
            $table->string('bookmarkable_type')->comment('نوعِ موجودیتِ نشان‌شده (نام مدل)');
            $table->unsignedBigInteger('bookmarkable_id')->comment('شناسهٔ موجودیتِ نشان‌شده');
            $table->timestamp('created_at')->nullable()->comment('زمان نشان‌کردن');

            $table->index(['bookmarkable_type', 'bookmarkable_id']);
            $table->unique(['user_id', 'bookmarkable_type', 'bookmarkable_id'], 'bookmark_unique');
        });

        // ---- پین‌ها ----
        Schema::create('pins', function (Blueprint $table) {
            $table->comment('پین‌ها — واسطِ چندریختیِ کاربر ↔ پروژه/گفتگو/پروندهٔ مشتری (سقفِ ۳ به‌ازای هر نوع)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ صاحبِ پین — کلید خارجی به users');
            $table->string('pinnable_type')->comment('نوعِ موجودیتِ پین‌شده (نام مدل)');
            $table->unsignedBigInteger('pinnable_id')->comment('شناسهٔ موجودیتِ پین‌شده');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ پین');
            $table->timestamp('created_at')->nullable()->comment('زمان پین‌کردن');

            $table->index(['pinnable_type', 'pinnable_id']);
            $table->unique(['user_id', 'pinnable_type', 'pinnable_id'], 'pin_unique');
        });

        // ---- لاگ فعالیت/ممیزی ----
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->comment('لاگ فعالیت — ممیزیِ چندریختی: سابقهٔ وظیفه، تنظیماتِ پروژه، پرونده، صورتجلسه');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('subject_type')->comment('نوعِ موجودیتِ موضوع (نام مدل)');
            $table->unsignedBigInteger('subject_id')->comment('شناسهٔ موجودیتِ موضوع');
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('کاربرِ انجام‌دهندهٔ تغییر — کلید خارجی به users');
            $table->string('action')->comment('نوعِ اقدام (created | updated | state_changed | ...)');
            $table->string('description')->nullable()->comment('شرحِ خوانا');
            $table->json('changes')->nullable()
                ->comment('تغییرات به‌صورت JSON ({before, after}) — مبنای بازگردانی');
            $table->boolean('is_revertable')->default(false)
                ->comment('آیا این تغییر قابلِ بازگردانی است؟');
            $table->timestamp('created_at')->nullable()->comment('زمان رخداد');

            $table->index(['subject_type', 'subject_id']);
        });

        // ---- کارهای ورودِ داده ----
        Schema::create('import_jobs', function (Blueprint $table) {
            $table->comment('کارهای ورودِ داده — مهاجرتِ داده از ترلو/اکسل/CSV');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('type')
                ->comment('نوع: trello | excel_tasks | csv_tasks | excel_customers');
            $table->string('status')->default('pending')
                ->comment('وضعیت: pending | processing | completed | failed');
            $table->string('source_disk')->nullable()->comment('دیسکِ فایلِ ورودی');
            $table->string('source_path')->nullable()->comment('مسیرِ فایلِ ورودی');
            $table->foreignId('target_project_id')->nullable()->constrained('projects')->nullOnDelete()
                ->comment('پروژهٔ مقصد (برای ورودِ وظایف) — کلید خارجی به projects');
            $table->json('column_mapping')->nullable()->comment('نگاشتِ ستون‌ها (JSON)');
            $table->json('options')->nullable()->comment('گزینه‌های ورود (JSON)');
            $table->unsignedInteger('total_rows')->default(0)->comment('کلِ ردیف‌ها');
            $table->unsignedInteger('processed_rows')->default(0)->comment('ردیف‌های پردازش‌شده');
            $table->unsignedInteger('success_count')->default(0)->comment('شمارِ موفق');
            $table->unsignedInteger('error_count')->default(0)->comment('شمارِ خطادار');
            $table->json('errors')->nullable()->comment('جزئیاتِ خطاهای هر ردیف (JSON)');
            $table->foreignId('initiated_by_user_id')->constrained('users')
                ->comment('آغازکنندهٔ ورود — کلید خارجی به users');
            $table->timestamp('started_at')->nullable()->comment('زمان آغازِ پردازش');
            $table->timestamp('finished_at')->nullable()->comment('زمان پایانِ پردازش');
            $table->timestamps();
        });

        // ---- سابقهٔ حضور ----
        Schema::create('presence_logs', function (Blueprint $table) {
            $table->comment('سابقهٔ حضور — بازه‌های حضورِ آنلاینِ هر کاربر برای مانیتورینگ');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ مرتبط — کلید خارجی به users');
            $table->string('status')->comment('وضعیت: online | away | busy | offline');
            $table->timestamp('started_at')->comment('زمان آغازِ این وضعیت');
            $table->timestamp('ended_at')->nullable()->comment('زمان پایانِ این وضعیت');
            $table->timestamps();
        });

        // ---- اعلان‌ها (استانداردِ Laravel) ----
        Schema::create('notifications', function (Blueprint $table) {
            $table->comment('اعلان‌ها — صفِ اعلانِ استانداردِ Laravel');

            $table->uuid('id')->primary()->comment('شناسهٔ یکتا (UUID)');
            $table->string('type')->comment('کلاسِ اعلان');
            $table->string('notifiable_type')->comment('نوعِ گیرنده (معمولاً User)');
            $table->unsignedBigInteger('notifiable_id')->comment('شناسهٔ گیرنده');
            $table->text('data')->comment('محتوای اعلان (JSON)');
            $table->timestamp('read_at')->nullable()->comment('زمان خوانده‌شدن');
            $table->timestamps();

            $table->index(['notifiable_type', 'notifiable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('presence_logs');
        Schema::dropIfExists('import_jobs');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('pins');
        Schema::dropIfExists('bookmarks');
        Schema::dropIfExists('mentions');
        Schema::dropIfExists('attachments');
        Schema::dropIfExists('labelables');
        Schema::dropIfExists('labels');
    }
};
