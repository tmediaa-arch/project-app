<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدولِ مرکزیِ عضویتِ کاربر در چندین میزکار — (آیتم #1).
 *
 * هر کاربر بر اساس شمارهٔ موبایل/ایمیل می‌تواند به چندین مستأجر (میزکار)
 * تعلق داشته باشد. هنگامِ login، کلیدِ همتاسازی شمارهٔ موبایل است؛ سپس
 * کاربر در switcher بالای صفحه می‌تواند یکی از میزکارهای خود را
 * انتخاب کند و JWT متناسب با همان tenant دریافت می‌کند.
 *
 * این جدول در پایگاه‌دادهٔ مرکزی (landlord) قرار دارد چون باید بین
 * tenantها مشترک باشد.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_workspace_memberships', function (Blueprint $table): void {
            $table->id();
            $table->string('mobile', 32)->index()->comment('شمارهٔ موبایل کاربر — کلیدِ همتاسازی');
            $table->string('tenant_id')->comment('شناسهٔ مستأجر در central');
            $table->unsignedBigInteger('user_id')->comment('شناسهٔ کاربر در پایگاه‌دادهٔ tenant');
            $table->string('role', 32)->default('member')->comment('owner | admin | member | guest');
            $table->string('display_name')->nullable()->comment('نمایش در workspace switcher');
            $table->timestamp('last_accessed_at')->nullable();
            $table->timestamps();

            $table->unique(['mobile', 'tenant_id']);
            $table->index(['tenant_id', 'user_id']);

            $table->foreign('tenant_id')
                ->references('id')->on('tenants')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_workspace_memberships');
    }
};
