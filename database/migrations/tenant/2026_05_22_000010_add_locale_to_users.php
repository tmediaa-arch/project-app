<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * افزودنِ ترجیحِ زبانِ کاربر — برای پشتیبانی از چندزبانگی.
 *
 * ستون: `locale` (مثلاً `fa` یا `en`). در صورتِ خالی، زبانِ پیش‌فرضِ
 * `config('app.locale')` استفاده می‌شود.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'locale')) {
                $table->string('locale', 8)->nullable()->after('status')
                    ->comment('ترجیحِ زبانِ کاربر (fa | en | …)');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'locale')) {
                $table->dropColumn('locale');
            }
        });
    }
};
