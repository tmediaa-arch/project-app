<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول یادداشت — پایگاه‌دادهٔ مستأجر.
 *
 * notes                : یادداشتِ شخصیِ کاملاً خصوصی (فقط سازنده می‌بیند).
 * note_checklist_items : ردیف‌های چک‌لیستِ یک یادداشت.
 *
 * مدل‌ها: App\Models\Tenant\{Note, NoteChecklistItem}.
 * رابطه: Note belongsTo(User) به‌عنوان مالک، hasMany(NoteChecklistItem).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- یادداشت‌ها ----
        Schema::create('notes', function (Blueprint $table) {
            $table->comment('یادداشت‌ها — یادداشت‌های شخصیِ خصوصی؛ بدونِ سازوکارِ اشتراک‌گذاری');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete()
                ->comment('مالکِ یادداشت — تنها بینندهٔ آن (کلید خارجی به users)');
            $table->string('title')->comment('عنوانِ یادداشت');
            $table->longText('body')->nullable()->comment('متنِ یادداشت');
            $table->string('color', 9)->nullable()->comment('رنگِ یادداشت (HEX)');
            $table->string('state')->default('active')
                ->comment('وضعیت: active (فعال) | archived (آرشیو) | deleted (حذف‌شده)');
            $table->string('image_path')->nullable()->comment('مسیرِ تصویرِ یادداشت');
            $table->timestamp('archived_at')->nullable()->comment('زمان آرشیو');
            $table->date('purge_after')->nullable()
                ->comment('تاریخِ پاک‌سازیِ دائمی — یادداشتِ حذف‌شده پس از ۳۰ روز پاک می‌شود');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم با امکانِ بازیابی');
        });

        // ---- ردیف‌های چک‌لیستِ یادداشت ----
        Schema::create('note_checklist_items', function (Blueprint $table) {
            $table->comment('ردیف‌های چک‌لیستِ یادداشت');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('note_id')->constrained('notes')->cascadeOnDelete()
                ->comment('یادداشتِ مرتبط — کلید خارجی به notes');
            $table->string('text')->comment('متنِ ردیف');
            $table->boolean('is_done')->default(false)->comment('آیا انجام شده است؟');
            $table->unsignedInteger('position')->default(0)->comment('ترتیبِ ردیف');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note_checklist_items');
        Schema::dropIfExists('notes');
    }
};
