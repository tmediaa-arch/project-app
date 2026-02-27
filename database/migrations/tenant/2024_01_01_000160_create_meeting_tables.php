<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول جلسه و صورتجلسه — پایگاه‌دادهٔ مستأجر.
 *
 * online_meetings              : جلسهٔ تصویریِ آنلاین.
 * online_meeting_participants  : جدولِ واسطِ کاربر ↔ جلسهٔ آنلاین.
 * meeting_minutes              : صورتجلسه (ساده یا پیشرفته).
 * meeting_agenda_items         : دستورِ جلسهٔ یک صورتجلسه.
 * meeting_resolutions          : مصوبه‌ها — هر مصوبه یک وظیفه تولید می‌کند.
 * meeting_participants         : جدولِ واسطِ شرکت‌کننده ↔ صورتجلسه (داخلی/خارجی)
 *                                — حضوروغیاب و امضا یکپارچه در همین جدول.
 * meeting_reports              : گزارش‌های ثبت‌شده روی یک صورتجلسه.
 *
 * مدل‌ها: App\Models\Tenant\{OnlineMeeting, OnlineMeetingParticipant, MeetingMinute,
 *         MeetingAgendaItem, MeetingResolution, MeetingParticipant, MeetingReport}.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- جلسه‌های آنلاین ----
        Schema::create('online_meetings', function (Blueprint $table) {
            $table->comment('جلسه‌های آنلاین — تماسِ تصویریِ گروهیِ درون‌مرورگر');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('conversation_id')->nullable()->constrained('conversations')->nullOnDelete()
                ->comment('گفتگوی مبدأ — کلید خارجی به conversations');
            $table->foreignId('project_id')->nullable()->constrained('projects')->nullOnDelete()
                ->comment('پروژهٔ مبدأ — کلید خارجی به projects');
            $table->foreignId('starter_id')->constrained('users')
                ->comment('آغازکنندهٔ جلسه — کلید خارجی به users');
            $table->string('room_token')->unique()->comment('توکنِ یکتای اتاقِ تماس');
            $table->string('status')->default('active')->comment('وضعیت: active | ended');
            $table->timestamp('started_at')->comment('زمان آغاز');
            $table->timestamp('ended_at')->nullable()->comment('زمان پایان');
            $table->timestamps();
        });

        // ---- شرکت‌کنندگانِ جلسهٔ آنلاین (واسط) ----
        Schema::create('online_meeting_participants', function (Blueprint $table) {
            $table->comment('شرکت‌کنندگانِ جلسهٔ آنلاین — جدولِ واسطِ کاربر ↔ جلسهٔ آنلاین');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('online_meeting_id')->constrained('online_meetings')->cascadeOnDelete()
                ->comment('جلسهٔ مرتبط — کلید خارجی به online_meetings');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ شرکت‌کننده — کلید خارجی به users');
            $table->timestamp('joined_at')->nullable()->comment('زمان پیوستن');
            $table->timestamp('left_at')->nullable()->comment('زمان ترکِ جلسه');
            $table->timestamps();

            $table->unique(['online_meeting_id', 'user_id']);
        });

        // ---- صورتجلسه‌ها ----
        Schema::create('meeting_minutes', function (Blueprint $table) {
            $table->comment('صورتجلسه‌ها — سندِ رسمیِ جلسه (ساده یا پیشرفته)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('project_id')->nullable()->constrained('projects')->cascadeOnDelete()
                ->comment('پروژهٔ میزبان — کلید خارجی به projects');
            $table->foreignId('customer_file_id')->nullable()->constrained('customer_files')->cascadeOnDelete()
                ->comment('پروندهٔ مشتریِ میزبان — کلید خارجی به customer_files');
            $table->foreignId('creator_id')->constrained('users')
                ->comment('سازندهٔ صورتجلسه — کلید خارجی به users');
            $table->string('type')->default('simple')
                ->comment('نوع: simple (ساده) | advanced (پیشرفته، گردش‌کارِ امضادار)');
            $table->string('state')->default('draft')
                ->comment('وضعیت (پیشرفته): draft | in_session | signing | operational');
            $table->string('subject')->comment('موضوعِ جلسه');
            $table->string('location')->nullable()->comment('مکانِ جلسه');
            $table->longText('body')->nullable()->comment('متنِ مشروحِ جلسه');
            $table->dateTime('held_at')->nullable()->comment('تاریخ و زمانِ برگزاری');
            $table->unsignedInteger('reminder_interval_minutes')->nullable()
                ->comment('فاصلهٔ یادآوریِ پیامکی (دقیقه)');
            $table->boolean('is_template')->default(false)->comment('آیا یک الگوی صورتجلسه است؟');
            $table->boolean('sms_invites_enabled')->default(false)
                ->comment('فعال‌بودنِ دعوت و یادآوریِ پیامکی');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم');
        });

        // ---- دستورِ جلسه ----
        Schema::create('meeting_agenda_items', function (Blueprint $table) {
            $table->comment('دستورِ جلسه — بندهای دستورجلسهٔ یک صورتجلسه');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('meeting_minute_id')->constrained('meeting_minutes')->cascadeOnDelete()
                ->comment('صورتجلسهٔ مرتبط — کلید خارجی به meeting_minutes');
            $table->string('text')->comment('متنِ بندِ دستورجلسه');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ بند');
            $table->timestamps();
        });

        // ---- مصوبه‌ها ----
        Schema::create('meeting_resolutions', function (Blueprint $table) {
            $table->comment('مصوبه‌ها — هر مصوبه یک وظیفه برای یک فرد تولید می‌کند');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('meeting_minute_id')->constrained('meeting_minutes')->cascadeOnDelete()
                ->comment('صورتجلسهٔ مرتبط — کلید خارجی به meeting_minutes');
            $table->foreignId('task_id')->nullable()->constrained('tasks')->nullOnDelete()
                ->comment('وظیفهٔ تولیدشده از این مصوبه — کلید خارجی به tasks');
            $table->text('text')->comment('متنِ مصوبه');
            $table->foreignId('assigned_user_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('فردِ مسئولِ مصوبه — کلید خارجی به users');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ مصوبه');
            $table->timestamps();
        });

        // ---- شرکت‌کنندگانِ صورتجلسه (واسط؛ شاملِ حضوروغیاب و امضا) ----
        Schema::create('meeting_participants', function (Blueprint $table) {
            $table->comment('شرکت‌کنندگانِ صورتجلسه — واسطِ کاربر/مهمانِ خارجی ↔ صورتجلسه؛ حضوروغیاب و امضا یکجا');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('meeting_minute_id')->constrained('meeting_minutes')->cascadeOnDelete()
                ->comment('صورتجلسهٔ مرتبط — کلید خارجی به meeting_minutes');
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ داخلی — کلید خارجی به users (برای شرکت‌کنندهٔ خارجی خالی است)');
            $table->string('external_name')->nullable()->comment('نامِ شرکت‌کنندهٔ خارجی');
            $table->string('external_phone')->nullable()->comment('تلفنِ شرکت‌کنندهٔ خارجی');
            $table->string('role')->default('attendee')
                ->comment('نقش: expert (کارشناس) | chair (رئیس) | secretary (دبیر) | observer (ناظر) | attendee');
            $table->string('attendance_status')->default('pending')
                ->comment('حضوروغیاب: pending | present | absent | excused');
            $table->timestamp('signed_at')->nullable()
                ->comment('زمان امضا — مبنای قاعدهٔ «نصف به‌علاوهٔ یک» برای عملیاتی‌شدن');
            $table->timestamp('invited_at')->nullable()->comment('زمان ارسالِ دعوت');
            $table->timestamps();
        });

        // ---- گزارش‌های صورتجلسه ----
        Schema::create('meeting_reports', function (Blueprint $table) {
            $table->comment('گزارش‌های صورتجلسه — گزارش‌های ثبت‌شده در جریانِ جلسه');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('meeting_minute_id')->constrained('meeting_minutes')->cascadeOnDelete()
                ->comment('صورتجلسهٔ مرتبط — کلید خارجی به meeting_minutes');
            $table->foreignId('author_id')->constrained('users')
                ->comment('نویسندهٔ گزارش — کلید خارجی به users');
            $table->text('body')->comment('متنِ گزارش');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meeting_reports');
        Schema::dropIfExists('meeting_participants');
        Schema::dropIfExists('meeting_resolutions');
        Schema::dropIfExists('meeting_agenda_items');
        Schema::dropIfExists('meeting_minutes');
        Schema::dropIfExists('online_meeting_participants');
        Schema::dropIfExists('online_meetings');
    }
};
