<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * افزودنِ ستونِ یادداشتِ حضور به جدولِ meeting_participants.
 *
 * این یادداشت برای مواردی مثل «با عذرخواهی — مأموریت» در فرم حضور و غیاب
 * استفاده می‌شود و پس از ثبت در سابقه حفظ می‌گردد.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('meeting_participants', function (Blueprint $table): void {
            if (! Schema::hasColumn('meeting_participants', 'attendance_note')) {
                $table->string('attendance_note')->nullable()->after('attendance_status')
                    ->comment('یادداشتِ حضور (مثلاً دلیلِ غیبت)');
            }
        });
    }

    public function down(): void
    {
        Schema::table('meeting_participants', function (Blueprint $table): void {
            if (Schema::hasColumn('meeting_participants', 'attendance_note')) {
                $table->dropColumn('attendance_note');
            }
        });
    }
};
