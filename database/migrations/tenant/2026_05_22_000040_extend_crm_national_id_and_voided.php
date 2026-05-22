<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * توسعهٔ CRM:
 *  - `national_id` در پرونده مشتری (آیتم #200)
 *  - state `voided` در FinancialDocument (آیتم #70) — قبلاً string بود
 *
 * در عمل، settlement_status را با حالت‌های جدید گسترش می‌دهیم.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_files', function (Blueprint $table): void {
            if (! Schema::hasColumn('customer_files', 'national_id')) {
                $table->string('national_id', 32)->nullable()->after('economic_code')
                    ->comment('شناسهٔ ملی شخص حقیقی یا حقوقی');
            }
        });
    }

    public function down(): void
    {
        Schema::table('customer_files', function (Blueprint $table): void {
            if (Schema::hasColumn('customer_files', 'national_id')) {
                $table->dropColumn('national_id');
            }
        });
    }
};
