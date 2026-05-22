<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * افزودنِ `customer_file_id` به جدولِ tasks — برای پیوندِ وظیفه به پروندهٔ مشتری.
 *
 * آیتم‌های ممیزی: #20 (فیلتر وظایف بر اساس پرونده)، #170 (نمایش پرونده در جزئیات وظیفه)،
 * #303 (نام پرونده در audit log).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table): void {
            if (! Schema::hasColumn('tasks', 'customer_file_id')) {
                $table->foreignId('customer_file_id')
                    ->nullable()
                    ->after('project_id')
                    ->constrained('customer_files')
                    ->nullOnDelete()
                    ->comment('پروندهٔ مشتری مرتبط — برای پیگیری از داخل CRM');
                $table->index('customer_file_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table): void {
            if (Schema::hasColumn('tasks', 'customer_file_id')) {
                $table->dropConstrainedForeignId('customer_file_id');
            }
        });
    }
};
