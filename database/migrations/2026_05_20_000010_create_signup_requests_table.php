<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدولِ درخواست‌های ثبت‌نام (سطح مرکزی/landlord).
 *
 * مالکانِ آینده، فلوی ثبت‌نامِ self-service را تکمیل می‌کنند و درخواست
 * در این جدول می‌نشیند تا مدیرِ سامانه پس از بررسی، میزکار و اکانتِ مالک
 * را در پایگاه‌دادهٔ tenant جدید provision کند.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signup_requests', function (Blueprint $table): void {
            $table->id();
            $table->string('mobile')->index();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('workspace_name');
            $table->string('password_hash');
            $table->string('status')->default('pending')->index();
            $table->foreignId('processed_by_admin_id')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('pending_invites', function (Blueprint $table): void {
            $table->id();
            $table->string('owner_mobile')->index();
            $table->string('invitee_mobile');
            $table->string('invitee_name')->nullable();
            $table->boolean('sent')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pending_invites');
        Schema::dropIfExists('signup_requests');
    }
};
