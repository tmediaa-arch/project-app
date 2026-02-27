<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * جدول «مستأجرها» — پایگاه‌دادهٔ مرکزی.
 *
 * هر ردیف یک مشتری/سازمان است و مرزِ چندمستأجری را تعریف می‌کند؛
 * هر مستأجر یک پایگاه‌دادهٔ کاملاً مجزا دارد (database-per-tenant با Stancl).
 *
 * مدل مرتبط: App\Models\Central\Tenant (وارثِ مدل Stancl).
 * روابط: hasMany(Domain)، hasMany(Subscription)، hasMany(Invoice)،
 *        hasMany(PlanChange)، hasMany(SupportTicket)، hasOne(Branding)،
 *        belongsTo(Plan) — پلن فعالِ جاری.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->comment('مستأجرها — فهرست مرکزی همهٔ مشتریان پلتفرم؛ مرزِ چندمستأجری');

            $table->string('id')->primary()
                ->comment('شناسهٔ یکتای مستأجر (UUID) — مبنای نام پایگاه‌دادهٔ اختصاصی');
            $table->string('name')
                ->comment('نام سازمان/شرکت مشتری');
            $table->string('slug')->unique()
                ->comment('شناسهٔ کوتاه و یکتا — برای زیردامنه و نام پایگاه‌داده');
            $table->string('database_name')->unique()
                ->comment('نام پایگاه‌دادهٔ اختصاصیِ این مستأجر');
            $table->unsignedBigInteger('plan_id')->nullable()->index()
                ->comment('پلن فعال — ارجاع به جدول plans (بدون کلید خارجیِ فیزیکی به‌دلیل ترتیب مهاجرت‌ها)');
            $table->string('status')->default('provisioning')->index()
                ->comment('وضعیت چرخهٔ عمر: provisioning | active | suspended | deactivated');
            $table->unsignedBigInteger('storage_used_bytes')->default(0)
                ->comment('حجم ذخیره‌سازی مصرف‌شده (بایت) — شمارندهٔ denormalized که با رویداد از سمت مستأجر به‌روز می‌شود');
            $table->unsignedInteger('user_count')->default(0)
                ->comment('تعداد کاربران فعال — شمارندهٔ denormalized برای پنل مدیر سامانه');
            $table->timestamp('last_activity_at')->nullable()
                ->comment('زمان آخرین فعالیت — شمارندهٔ denormalized');

            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم — دورهٔ نگه‌داری پیش از حذف دائمیِ پایگاه‌داده');
            $table->json('data')->nullable()
                ->comment('دادهٔ اضافیِ Stancl (ستون‌های مجازی)');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants');
    }
};
