<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول وظیفه — پایگاه‌دادهٔ مستأجر.
 *
 * tasks             : وظیفه — واحدِ جهان‌شمولِ کار؛ هر وظیفه دقیقاً به یک پروژه تعلق دارد.
 * task_assignees    : جدولِ واسطِ کاربر ↔ وظیفه (انجام‌دهنده/تأییدکننده).
 * checklist_items   : ردیف‌های چک‌لیستِ یک وظیفه.
 * recurrence_rules  : قاعدهٔ تکرارِ یک وظیفه (یک‌به‌یک).
 * task_reports      : گزارش‌های پیشرفت روی یک وظیفه (با امکانِ پاسخ).
 * task_dependencies : جدولِ واسطِ خودارجاعِ وظیفه ↔ وظیفه (گرافِ پیش‌نیاز/وابسته).
 * task_visits       : جدولِ واسطِ کاربر ↔ وظیفه — ردیابیِ بازدید.
 *
 * مدل‌ها: App\Models\Tenant\{Task, TaskAssignee, ChecklistItem, RecurrenceRule,
 *         TaskReport, TaskDependency, TaskVisit}.
 * روابط: Task belongsTo(Project)/belongsTo(BoardColumn)/belongsTo(Phase)،
 *        belongsToMany(User) از طریق task_assignees، hasMany(ChecklistItem/TaskReport).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- وظیفه‌ها ----
        Schema::create('tasks', function (Blueprint $table) {
            $table->comment('وظیفه‌ها — واحدِ جهان‌شمولِ کار');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete()
                ->comment('پروژهٔ مالک — هر وظیفه دقیقاً به یک پروژه تعلق دارد (کلید خارجی به projects)');
            $table->foreignId('creator_id')->constrained('users')
                ->comment('سازندهٔ وظیفه — کلید خارجی به users');
            $table->foreignId('board_column_id')->nullable()->constrained('board_columns')->nullOnDelete()
                ->comment('ستونِ بُردِ جاری — کلید خارجی به board_columns');
            $table->foreignId('phase_id')->nullable()->constrained('phases')->nullOnDelete()
                ->comment('فازِ گانت — کلید خارجی به phases (وظیفه می‌تواند مستقل/بدون فاز باشد)');
            $table->foreignId('source_template_id')->nullable()->constrained('tasks')->nullOnDelete()
                ->comment('الگوی مبدأ در صورتِ ساخت از روی الگو — خودارجاع به tasks');
            $table->string('title')->comment('عنوانِ وظیفه');
            $table->text('description')->nullable()->comment('توضیحاتِ وظیفه');
            $table->string('state')->default('active')
                ->comment('وضعیت: unassigned | active | awaiting_approval | completed (حذف با حذف‌نرم)');
            $table->unsignedTinyInteger('progress_percent')->default(0)
                ->comment('درصد پیشرفتِ وظیفه (۰ تا ۱۰۰)');
            $table->decimal('weight', 8, 2)->nullable()
                ->comment('وزنِ وظیفه — خوراکِ الگوریتمِ پیشرفتِ وزنیِ پروژه (نسخهٔ پیشرفته)');
            $table->timestamp('reminder_at')->nullable()->comment('زمان یادآوری');
            $table->timestamp('due_at')->nullable()->comment('تاریخ سررسید (نسخهٔ پیشرفته)');
            $table->timestamp('starts_at')->nullable()->comment('زمان شروع — برای نوارِ گانت');
            $table->timestamp('completed_at')->nullable()->comment('زمان تکمیل');
            $table->boolean('is_template')->default(false)
                ->comment('آیا این رکورد یک الگوی وظیفه است؟');
            $table->boolean('is_shared')->default(false)
                ->comment('وظیفهٔ مشترکِ چندانجام‌دهنده با معناشناسیِ «رقابت برای تکمیل»');
            $table->unsignedInteger('board_position')->default(0)
                ->comment('ترتیبِ کارت در ستونِ بُرد');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم با امکانِ بازیابی');
        });

        // ---- انجام‌دهندگان/تأییدکنندگان (واسط کاربر ↔ وظیفه) ----
        Schema::create('task_assignees', function (Blueprint $table) {
            $table->comment('انجام‌دهندگان وظیفه — جدولِ واسطِ کاربر ↔ وظیفه');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete()
                ->comment('وظیفهٔ مرتبط — کلید خارجی به tasks');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ مرتبط — کلید خارجی به users');
            $table->string('role')->default('assignee')
                ->comment('نقش: assignee (انجام‌دهنده) | approver (تأییدکنندهٔ نهایی)');
            $table->timestamp('completed_at')->nullable()
                ->comment('زمان تکمیل توسطِ این کاربر — برای ردیابیِ وظیفهٔ مشترک');
            $table->timestamp('assigned_at')->nullable()->comment('زمان تخصیص');
            $table->timestamps();

            $table->unique(['task_id', 'user_id', 'role']);
        });

        // ---- ردیف‌های چک‌لیست ----
        Schema::create('checklist_items', function (Blueprint $table) {
            $table->comment('ردیف‌های چک‌لیست — زیرگام‌های یک وظیفه (نسخهٔ پیشرفته)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete()
                ->comment('وظیفهٔ مرتبط — کلید خارجی به tasks');
            $table->string('text')->comment('متنِ ردیف');
            $table->boolean('is_done')->default(false)->comment('آیا انجام شده است؟');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ ردیف');
            $table->foreignId('completed_by_user_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('تیک‌زنندهٔ ردیف — کلید خارجی به users');
            $table->timestamp('completed_at')->nullable()->comment('زمان تیک‌خوردن');
            $table->timestamps();
        });

        // ---- قاعدهٔ تکرار ----
        Schema::create('recurrence_rules', function (Blueprint $table) {
            $table->comment('قاعدهٔ تکرار — الگوی تکرارِ یک وظیفه');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('task_id')->unique()->constrained('tasks')->cascadeOnDelete()
                ->comment('وظیفهٔ مرتبط — کلید خارجیِ یک‌به‌یک به tasks');
            $table->string('frequency')
                ->comment('بسامد: daily | weekly | monthly | yearly | custom');
            $table->unsignedInteger('interval')->default(1)->comment('فاصلهٔ تکرار (هر N واحد)');
            $table->json('custom_config')->nullable()->comment('پیکربندیِ سفارشیِ تکرار (JSON)');
            $table->string('end_condition')->default('never')
                ->comment('شرطِ پایان: never | after_count | until_date');
            $table->unsignedInteger('end_count')->nullable()->comment('تعدادِ تکرار تا پایان');
            $table->date('end_date')->nullable()->comment('تاریخِ پایانِ تکرار');
            $table->unsignedInteger('occurrences_created')->default(0)
                ->comment('تعدادِ نمونه‌های ساخته‌شده تاکنون');
            $table->timestamp('cancelled_at')->nullable()->comment('زمان لغوِ تکرار');
            $table->timestamps();
        });

        // ---- گزارش‌های وظیفه ----
        Schema::create('task_reports', function (Blueprint $table) {
            $table->comment('گزارش‌های وظیفه — گزارشِ پیشرفت و پاسخ به آن');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete()
                ->comment('وظیفهٔ مرتبط — کلید خارجی به tasks');
            $table->foreignId('author_id')->constrained('users')
                ->comment('نویسندهٔ گزارش — کلید خارجی به users');
            $table->text('body')->comment('متنِ گزارش');
            $table->foreignId('reply_to_report_id')->nullable()->constrained('task_reports')->nullOnDelete()
                ->comment('گزارشی که این گزارش پاسخِ آن است — خودارجاع به task_reports');
            $table->timestamps();
        });

        // ---- وابستگی‌های وظیفه (واسط خودارجاع) ----
        Schema::create('task_dependencies', function (Blueprint $table) {
            $table->comment('وابستگی‌های وظیفه — گرافِ جهت‌دارِ پیش‌نیاز ← وابسته');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('predecessor_task_id')->constrained('tasks')->cascadeOnDelete()
                ->comment('وظیفهٔ پیش‌نیاز — کلید خارجی به tasks');
            $table->foreignId('dependent_task_id')->constrained('tasks')->cascadeOnDelete()
                ->comment('وظیفهٔ وابسته — کلید خارجی به tasks');
            $table->boolean('is_valid')->default(true)
                ->comment('اعتبارِ وابستگی — مشتق: هم‌پوشانیِ بازهٔ زمانی آن را نامعتبر (پیکانِ قرمز) می‌کند');
            $table->timestamps();

            $table->unique(['predecessor_task_id', 'dependent_task_id'], 'task_dependency_unique');
        });

        // ---- بازدیدهای وظیفه (واسط کاربر ↔ وظیفه) ----
        Schema::create('task_visits', function (Blueprint $table) {
            $table->comment('بازدیدهای وظیفه — ردیابیِ اینکه چه کسی و چه زمانی وظیفه را دید (F-TASK-16)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('task_id')->constrained('tasks')->cascadeOnDelete()
                ->comment('وظیفهٔ مرتبط — کلید خارجی به tasks');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('بازدیدکننده — کلید خارجی به users');
            $table->timestamp('first_visited_at')->nullable()->comment('نخستین بازدید');
            $table->timestamp('last_visited_at')->nullable()->comment('آخرین بازدید');
            $table->unsignedInteger('visit_count')->default(0)->comment('شمارِ کلِ بازدیدها');
            $table->timestamps();

            $table->unique(['task_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_visits');
        Schema::dropIfExists('task_dependencies');
        Schema::dropIfExists('task_reports');
        Schema::dropIfExists('recurrence_rules');
        Schema::dropIfExists('checklist_items');
        Schema::dropIfExists('task_assignees');
        Schema::dropIfExists('tasks');
    }
};
