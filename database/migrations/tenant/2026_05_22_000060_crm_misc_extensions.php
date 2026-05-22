<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * توسعه‌های متفرقه:
 *  - financial_documents.settlement_status — اضافه شدنِ حالت‌های `voided` (آیتم #70)
 *    و `overdue` (آیتم #106) به سطح اپ (DB رشته‌ای است، فقط در منطق اعمال می‌شود)
 *  - tasks.meeting_id — برای پیوندِ وظیفه به صورتجلسه (آیتم #68)
 *  - notes.is_pinned — نشان‌گذاریِ پین (آیتم #74)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table): void {
            if (! Schema::hasColumn('tasks', 'meeting_minute_id')) {
                $table->foreignId('meeting_minute_id')
                    ->nullable()
                    ->after('customer_file_id')
                    ->constrained('meeting_minutes')
                    ->nullOnDelete()
                    ->comment('صورتجلسهٔ متصل (در صورتیکه وظیفه از مصوبه ساخته شده)');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table): void {
            if (Schema::hasColumn('tasks', 'meeting_minute_id')) {
                $table->dropConstrainedForeignId('meeting_minute_id');
            }
        });
    }
};
