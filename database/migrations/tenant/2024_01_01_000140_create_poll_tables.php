<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول نظرسنجی — پایگاه‌دادهٔ مستأجر.
 *
 * polls          : نظرسنجی — درون هر سطحِ گفتگو ساخته می‌شود.
 * poll_questions : سؤال‌های یک نظرسنجی.
 * poll_options   : گزینه‌های هر سؤال.
 * poll_votes     : جدولِ واسطِ گزینه ↔ کاربر — آرای ثبت‌شده.
 *
 * مدل‌ها: App\Models\Tenant\{Poll, PollQuestion, PollOption, PollVote}.
 * روابط: Poll belongsTo(Conversation)، hasMany(PollQuestion)؛
 *        PollQuestion hasMany(PollOption)؛ PollOption hasMany(PollVote).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- نظرسنجی‌ها ----
        Schema::create('polls', function (Blueprint $table) {
            $table->comment('نظرسنجی‌ها — موتورِ نظرسنجیِ مشترکِ همهٔ سطوحِ گفتگو');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete()
                ->comment('گفتگوی میزبان — کلید خارجی به conversations');
            $table->foreignId('creator_id')->constrained('users')
                ->comment('سازندهٔ نظرسنجی — کلید خارجی به users');
            $table->string('title')->comment('عنوانِ نظرسنجی');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->string('mode')->default('normal')
                ->comment('حالت: normal | secret | multi | quiz | survey | quiz_survey');
            $table->string('result_visibility')->default('public')
                ->comment('رؤیتِ نتایج: public | admin_only | hidden');
            $table->string('state')->default('draft')
                ->comment('چرخهٔ عمر: draft | started | ended');
            $table->boolean('is_template')->default(false)
                ->comment('آیا این رکورد یک الگوی قابلِ استفادهٔ مجدد است؟');
            $table->timestamp('started_at')->nullable()->comment('زمان آغاز');
            $table->timestamp('ended_at')->nullable()->comment('زمان پایان');
            $table->timestamps();
        });

        // ---- سؤال‌ها ----
        Schema::create('poll_questions', function (Blueprint $table) {
            $table->comment('سؤال‌های نظرسنجی');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('poll_id')->constrained('polls')->cascadeOnDelete()
                ->comment('نظرسنجیِ مرتبط — کلید خارجی به polls');
            $table->string('text')->comment('متنِ سؤال');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ سؤال');
            $table->timestamps();
        });

        // ---- گزینه‌ها ----
        Schema::create('poll_options', function (Blueprint $table) {
            $table->comment('گزینه‌های هر سؤالِ نظرسنجی');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('poll_question_id')->constrained('poll_questions')->cascadeOnDelete()
                ->comment('سؤالِ مرتبط — کلید خارجی به poll_questions');
            $table->string('text')->comment('متنِ گزینه');
            $table->boolean('is_correct')->default(false)
                ->comment('آیا گزینهٔ درست است؟ (در حالتِ آزمون)');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ گزینه');
            $table->timestamps();
        });

        // ---- آرا (واسط گزینه ↔ کاربر) ----
        Schema::create('poll_votes', function (Blueprint $table) {
            $table->comment('آرا — جدولِ واسطِ گزینه ↔ کاربر');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('poll_option_id')->constrained('poll_options')->cascadeOnDelete()
                ->comment('گزینهٔ انتخاب‌شده — کلید خارجی به poll_options');
            $table->foreignId('poll_question_id')->constrained('poll_questions')->cascadeOnDelete()
                ->comment('سؤالِ مرتبط — denormalized برای اعمالِ محدودیتِ یکتایی');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('رأی‌دهنده — کلید خارجی به users');
            $table->timestamp('voted_at')->comment('زمان ثبتِ رأی');

            $table->unique(['poll_question_id', 'user_id', 'poll_option_id'], 'poll_vote_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('poll_votes');
        Schema::dropIfExists('poll_options');
        Schema::dropIfExists('poll_questions');
        Schema::dropIfExists('polls');
    }
};
