<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * افزودنِ «پیامِ سنجاق‌شده» به گفتگوها.
 *
 * هر گفتگو می‌تواند یک پیام را به‌عنوان پیامِ سنجاق‌شده داشته باشد که در
 * بالای رابطِ چت نمایش داده می‌شود.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('conversations', function (Blueprint $table): void {
            $table->foreignId('pinned_message_id')->nullable()->after('icon_path')
                ->constrained('messages')->nullOnDelete()
                ->comment('پیامِ سنجاق‌شدهٔ گفتگو');
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('pinned_message_id');
        });
    }
};
