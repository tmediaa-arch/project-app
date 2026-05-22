<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * توسعه قابلیت‌های نظرسنجی:
 *  - `is_correct` روی PollOption برای حالتِ آزمون (quiz)
 *  - `multi_answer` روی PollQuestion برای حالتِ چندپاسخی
 *  - `results_visibility` روی Poll: who_can_see (creator/participants/all)
 *  - `is_quiz` روی Poll
 *
 * آیتم‌های ممیزی: #92، #94، #95
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('polls', function (Blueprint $table): void {
            if (! Schema::hasColumn('polls', 'is_quiz')) {
                $table->boolean('is_quiz')->default(false)->after('state')
                    ->comment('حالتِ آزمون — گزینه‌ها is_correct دارند');
            }
            if (! Schema::hasColumn('polls', 'results_visibility')) {
                $table->string('results_visibility', 20)->default('participants')->after('is_quiz')
                    ->comment('participants | creator_only | all');
            }
        });

        Schema::table('poll_questions', function (Blueprint $table): void {
            if (! Schema::hasColumn('poll_questions', 'multi_answer')) {
                $table->boolean('multi_answer')->default(false)->after('position')
                    ->comment('پاسخ چندتایی برای این پرسش مجاز است؟');
            }
        });

        Schema::table('poll_options', function (Blueprint $table): void {
            if (! Schema::hasColumn('poll_options', 'is_correct')) {
                $table->boolean('is_correct')->default(false)->after('text')
                    ->comment('در حالتِ آزمون، آیا گزینه صحیح است؟');
            }
        });
    }

    public function down(): void
    {
        Schema::table('polls', function (Blueprint $table): void {
            if (Schema::hasColumn('polls', 'is_quiz')) $table->dropColumn('is_quiz');
            if (Schema::hasColumn('polls', 'results_visibility')) $table->dropColumn('results_visibility');
        });
        Schema::table('poll_questions', function (Blueprint $table): void {
            if (Schema::hasColumn('poll_questions', 'multi_answer')) $table->dropColumn('multi_answer');
        });
        Schema::table('poll_options', function (Blueprint $table): void {
            if (Schema::hasColumn('poll_options', 'is_correct')) $table->dropColumn('is_correct');
        });
    }
};
