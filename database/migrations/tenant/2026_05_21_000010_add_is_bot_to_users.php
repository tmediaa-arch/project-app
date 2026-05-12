<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * افزودنِ پرچمِ `is_bot` به جدولِ users — برای کاربرِ بات دستیار (F-ASST-1).
 *
 * بات دستیار یک کاربرِ ویژه با نقشِ `bot` و این پرچم است که به‌طورِ خودکار
 * در زمانِ provisioning مستأجر ساخته می‌شود و در فهرستِ اعضای میزکار
 * نمایش داده نمی‌شود.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'is_bot')) {
                $table->boolean('is_bot')->default(false)->after('status')
                    ->comment('کاربرِ بات (مثلِ دستیار) — در فهرستِ اعضا مخفی است');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (Schema::hasColumn('users', 'is_bot')) {
                $table->dropColumn('is_bot');
            }
        });
    }
};
