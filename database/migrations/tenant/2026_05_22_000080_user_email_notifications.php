<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * افزودنِ `notify_via_email` به کاربر — برای فعال‌سازیِ ارسالِ نوتیفیکیشن‌های
 * مهم به ایمیل (آیتم #113). به‌صورتِ پیش‌فرض غیرفعال است.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'notify_via_email')) {
                $table->boolean('notify_via_email')->default(false)->after('two_factor_secret');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'notify_via_email')) {
                $table->dropColumn('notify_via_email');
            }
        });
    }
};
