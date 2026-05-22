<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدولِ پیشنهادات کاربر — برای ثبتِ feedback از داخل داشبورد (آیتم #350).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_feedback', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kind', 32)->default('suggestion')->comment('suggestion | bug | praise');
            $table->text('body');
            $table->string('contact_email')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['kind', 'reviewed_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_feedback');
    }
};
