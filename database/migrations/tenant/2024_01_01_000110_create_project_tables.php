<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول پروژه — پایگاه‌دادهٔ مستأجر.
 *
 * projects                  : پروژه — ظرفِ وظایف و واحدِ همکاری.
 * project_members           : جدولِ واسطِ کاربر ↔ پروژه (با نقش و آخرین بازدید).
 * project_group_categories  : گروه‌های نام‌دارِ سازماندهیِ پروژه‌ها.
 * project_group_assignments : جدولِ واسطِ پروژه ↔ گروه (چند‌به‌چند).
 * boards                    : بُردِ کانبانِ هر پروژه (یک‌به‌یک) — پیشرفت را کش می‌کند.
 * board_columns             : ستون‌های بُرد — هر ستون درصد پیشرفتِ خود را کش می‌کند.
 * phases                    : فازهای گانتِ یک پروژه.
 * gantt_charts              : تنظیماتِ گانت‌چارتِ هر پروژه (یک‌به‌یک).
 *
 * مدل‌ها: App\Models\Tenant\{Project, ProjectMember, ProjectGroupCategory,
 *         Board, BoardColumn, Phase, GanttChart}.
 * روابط کلیدی: Project hasMany(Task)/hasMany(Phase)/hasOne(Board)/hasOne(GanttChart)،
 *              belongsToMany(ProjectGroupCategory)، belongsToMany(User) از طریق project_members.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- پروژه‌ها ----
        Schema::create('projects', function (Blueprint $table) {
            $table->comment('پروژه‌ها — ظرفِ وظایف؛ هرگز حذف نمی‌شوند، فقط آرشیو');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('title')->comment('عنوان پروژه');
            $table->text('description')->nullable()->comment('توضیحات پروژه');
            $table->string('color', 9)->default('#2563eb')->comment('رنگِ پروژه (HEX)');
            $table->string('cover_image_path')->nullable()->comment('مسیرِ تصویرِ نمایهٔ پروژه');
            $table->string('type')->default('simple')
                ->comment('نوع: simple (ساده) | advanced (پیشرفته) — تبدیل یک‌طرفه است');
            $table->string('status')->default('active')
                ->comment('وضعیت: active (فعال) | archived (آرشیوشده)');
            $table->foreignId('creator_id')->constrained('users')
                ->comment('سازندهٔ پروژه — کلید خارجی به users');
            $table->json('advanced_settings')->nullable()
                ->comment('سوییچ‌های نسخهٔ پیشرفته به‌صورت JSON: محدودیتِ ساخت/ویرایشِ وظیفه، فعال‌بودنِ سررسید/وزن/پیشرفتِ وزنی، فعال‌بودنِ ماژول‌ها (گانت، صورتجلسهٔ پیشرفته)');
            $table->decimal('progress_percent', 5, 2)->default(0)
                ->comment('درصد پیشرفتِ کل پروژه — کشِ مشتق از وظایف (الگوریتم پیشرفتِ وزنی)');
            $table->timestamp('archived_at')->nullable()->comment('زمان آرشیو');
            $table->foreignId('archived_by_user_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('کاربرِ آرشیوکننده — کلید خارجی به users');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم — جدا از وضعیتِ آرشیو');
        });

        // ---- اعضای پروژه (واسط کاربر ↔ پروژه) ----
        Schema::create('project_members', function (Blueprint $table) {
            $table->comment('اعضای پروژه — جدولِ واسطِ کاربر ↔ پروژه با نقش و دادهٔ بازدید');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete()
                ->comment('پروژهٔ مرتبط — کلید خارجی به projects');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ عضو — کلید خارجی به users');
            $table->string('role')->default('member')
                ->comment('نقش در پروژه: member (عضو) | manager (مدیر)');
            $table->boolean('notifications_enabled')->default(true)
                ->comment('فعال‌بودنِ اعلانِ این پروژه برای کاربر');
            $table->boolean('gantt_readonly')->default(false)
                ->comment('دسترسیِ فقط‌خواندنیِ گانت برای این عضو (F-GANTT-6)');
            $table->boolean('monitoring_only')->default(false)
                ->comment('دسترسیِ فقط‌مانیتورینگِ پروژه برای این عضو');
            $table->timestamp('last_visited_at')->nullable()
                ->comment('آخرین بازدیدِ کاربر از پروژه — مبنای بجِ «تغییرات از آخرین بازدید» (F-PROJ-11)');
            $table->timestamp('joined_at')->nullable()->comment('زمان عضویت');
            $table->timestamps();

            $table->unique(['project_id', 'user_id']);
        });

        // ---- گروه‌های پروژه ----
        Schema::create('project_group_categories', function (Blueprint $table) {
            $table->comment('گروه‌های پروژه — دسته‌بندیِ نام‌دارِ سازماندهیِ پروژه‌ها');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('title')->comment('عنوان گروه');
            $table->string('color', 9)->nullable()->comment('رنگِ گروه (HEX)');
            $table->foreignId('creator_id')->constrained('users')
                ->comment('سازندهٔ گروه — کلید خارجی به users');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ نمایش');
            $table->timestamps();
        });

        // ---- تخصیصِ پروژه به گروه (واسطِ چند‌به‌چند) ----
        Schema::create('project_group_assignments', function (Blueprint $table) {
            $table->comment('تخصیصِ گروهِ پروژه — جدولِ واسطِ پروژه ↔ گروه (یک پروژه می‌تواند در چند گروه باشد)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete()
                ->comment('پروژهٔ مرتبط — کلید خارجی به projects');
            $table->foreignId('project_group_category_id')->constrained('project_group_categories')->cascadeOnDelete()
                ->comment('گروهِ مرتبط — کلید خارجی به project_group_categories');
            $table->timestamps();

            $table->unique(['project_id', 'project_group_category_id'], 'project_group_unique');
        });

        // ---- بُردها ----
        Schema::create('boards', function (Blueprint $table) {
            $table->comment('بُردها — بُردِ کانبانِ هر پروژه؛ درصد پیشرفت را کش می‌کند');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('project_id')->unique()->constrained('projects')->cascadeOnDelete()
                ->comment('پروژهٔ مالکِ بُرد — کلید خارجیِ یک‌به‌یک به projects');
            $table->decimal('progress_percent', 5, 2)->default(0)
                ->comment('درصد پیشرفتِ کلِ بُرد — کشِ مشتق');
            $table->timestamps();
        });

        // ---- ستون‌های بُرد ----
        Schema::create('board_columns', function (Blueprint $table) {
            $table->comment('ستون‌های بُرد — هر ستون درصد پیشرفتِ خود را کش می‌کند (F-PROJ-8)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('board_id')->constrained('boards')->cascadeOnDelete()
                ->comment('بُردِ مرتبط — کلید خارجی به boards');
            $table->string('title')->comment('عنوان ستون');
            $table->string('preset_type')->default('custom')
                ->comment('نوعِ پیش‌فرض: kanban | org_unit | team_member | weekday | custom');
            $table->string('color', 9)->nullable()->comment('رنگِ ستون (HEX)');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ ستون در بُرد');
            $table->decimal('progress_percent', 5, 2)->default(0)
                ->comment('درصد پیشرفتِ این ستون — کشِ مشتق برای نمودارِ هر ستون');
            $table->boolean('is_done_column')->default(false)
                ->comment('آیا این ستون معادلِ «انجام‌شده» است؟ (مهم برای import و معناشناسیِ تکمیل)');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم — ستون فقط در صورتِ خالی‌بودن حذف می‌شود');
        });

        // ---- فازها ----
        Schema::create('phases', function (Blueprint $table) {
            $table->comment('فازها — گروه‌بندیِ مرتبِ وظایف در نمای گانت');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete()
                ->comment('پروژهٔ مرتبط — کلید خارجی به projects');
            $table->string('title')->comment('عنوان فاز');
            $table->string('color', 9)->nullable()->comment('رنگِ فاز (HEX)');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ فاز');
            $table->date('starts_at')->nullable()->comment('شروعِ فاز — مشتق از وظایف');
            $table->date('ends_at')->nullable()->comment('پایانِ فاز — مشتق از وظایف');
            $table->timestamps();
        });

        // ---- گانت‌چارت ----
        Schema::create('gantt_charts', function (Blueprint $table) {
            $table->comment('گانت‌چارت — تنظیماتِ نمای خط زمانیِ هر پروژه');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('project_id')->unique()->constrained('projects')->cascadeOnDelete()
                ->comment('پروژهٔ مالکِ گانت — کلید خارجیِ یک‌به‌یک به projects');
            $table->boolean('is_enabled')->default(false)
                ->comment('آیا ماژولِ گانت برای پروژه فعال است؟');
            $table->string('zoom_level')->default('week')
                ->comment('بزرگ‌نماییِ پیش‌فرض: day | week | month | quarter');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gantt_charts');
        Schema::dropIfExists('phases');
        Schema::dropIfExists('board_columns');
        Schema::dropIfExists('boards');
        Schema::dropIfExists('project_group_assignments');
        Schema::dropIfExists('project_group_categories');
        Schema::dropIfExists('project_members');
        Schema::dropIfExists('projects');
    }
};
