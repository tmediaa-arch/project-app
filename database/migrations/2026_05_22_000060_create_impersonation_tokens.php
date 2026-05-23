<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول مرکزیِ توکن‌های impersonation — برای حلِ مشکلِ tenant-scoped cache.
 *
 * توکن در پنلِ landlord ساخته می‌شود (در central) و در پنلِ tenant مصرف
 * می‌شود. کش به‌خاطر CacheTenancyBootstrapper بین این دو زمینه جابجا
 * نمی‌شود؛ بنابراین به جدولِ central متکی می‌شویم.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impersonation_tokens', function (Blueprint $table): void {
            $table->id();
            $table->string('token', 64)->unique();
            $table->string('tenant_id')->index();
            $table->unsignedBigInteger('admin_id')->nullable();
            $table->string('admin_name')->nullable();
            $table->text('reason')->nullable();
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impersonation_tokens');
    }
};
