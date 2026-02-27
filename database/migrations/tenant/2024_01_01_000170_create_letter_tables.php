<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول نامه و دبیرخانه — پایگاه‌دادهٔ مستأجر.
 *
 * letters               : نامهٔ رسمیِ درون‌سازمانی (اصلی/پاسخ/ارجاع).
 * letter_recipients     : جدولِ واسطِ کاربر ↔ نامه (گیرنده/رونوشت + رسیدِ خواندن).
 * paraphs               : پاراف — یادداشت/پاسخ روی نامه یا بخشی از آن.
 * registry_series       : سری‌های شماره‌گذاریِ دبیرخانه (وارده/صادره).
 * letter_registries     : ثبتِ دبیرخانه‌ایِ یک نامه با شماره و تاریخ.
 * letter_customer_links : جدولِ واسطِ نامه ↔ پروندهٔ مشتری (چند‌به‌چند).
 *
 * مدل‌ها: App\Models\Tenant\{Letter, LetterRecipient, Paraph, RegistrySeries,
 *         LetterRegistry, LetterCustomerLink}.
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- نامه‌ها ----
        Schema::create('letters', function (Blueprint $table) {
            $table->comment('نامه‌ها — مکاتباتِ رسمیِ درون‌سازمانی');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('author_id')->constrained('users')
                ->comment('نویسندهٔ نامه — کلید خارجی به users');
            $table->string('subject')->comment('موضوعِ نامه');
            $table->longText('body')->comment('متنِ غنیِ نامه');
            $table->foreignId('parent_letter_id')->nullable()->constrained('letters')->nullOnDelete()
                ->comment('نامهٔ مبدأ در زنجیرهٔ پاسخ/ارجاع — خودارجاع به letters');
            $table->string('kind')->default('original')
                ->comment('نوع: original (اصلی) | reply (پاسخ) | forward (ارجاع)');
            $table->boolean('is_archived')->default(false)
                ->comment('آیا نامه آرشیو شده است؟ (پرچمِ متعامد با پاسخ/ارجاع/ثبت)');
            $table->timestamp('archived_at')->nullable()->comment('زمان آرشیو');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم با امکانِ بازیابی');
        });

        // ---- گیرندگانِ نامه (واسط) ----
        Schema::create('letter_recipients', function (Blueprint $table) {
            $table->comment('گیرندگانِ نامه — جدولِ واسطِ کاربر ↔ نامه؛ شاملِ رسیدِ خواندن');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('letter_id')->constrained('letters')->cascadeOnDelete()
                ->comment('نامهٔ مرتبط — کلید خارجی به letters');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ گیرنده — کلید خارجی به users');
            $table->string('kind')->default('to')
                ->comment('نوعِ گیرنده: to (اصلی) | cc (رونوشت)');
            $table->timestamp('read_at')->nullable()
                ->comment('زمان بازکردنِ نامه توسطِ گیرنده — رسیدِ خواندن (F-LET-7)');
            $table->timestamps();

            $table->unique(['letter_id', 'user_id']);
        });

        // ---- پاراف‌ها ----
        Schema::create('paraphs', function (Blueprint $table) {
            $table->comment('پاراف‌ها — یادداشت/پاسخ روی نامه یا بخشی از آن');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('letter_id')->constrained('letters')->cascadeOnDelete()
                ->comment('نامهٔ مرتبط — کلید خارجی به letters');
            $table->foreignId('author_id')->constrained('users')
                ->comment('نویسندهٔ پاراف — کلید خارجی به users');
            $table->string('kind')->default('comment')
                ->comment('نوع: reply (پاسخِ پاراف) | number_registration (ثبتِ شمارهٔ وارده) | comment');
            $table->text('body')->comment('متنِ پاراف');
            $table->text('target_excerpt')->nullable()
                ->comment('بخشِ هدف از نامه — برای پاسخ به بخشی مشخص (F-LET-4)');
            $table->timestamps();
        });

        // ---- سری‌های شماره‌گذاری ----
        Schema::create('registry_series', function (Blueprint $table) {
            $table->comment('سری‌های شماره‌گذاریِ دبیرخانه — پشتیبانی از چند سری');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('title')->comment('عنوانِ سری');
            $table->string('direction')->comment('جهت: inbound (وارده) | outbound (صادره)');
            $table->string('prefix')->nullable()->comment('پیشوندِ شماره');
            $table->string('suffix')->nullable()->comment('پسوندِ شماره');
            $table->unsignedBigInteger('next_number')->default(1)
                ->comment('شمارهٔ بعدیِ خودافزاینده در این سری');
            $table->timestamps();
        });

        // ---- ثبت‌های دبیرخانه ----
        Schema::create('letter_registries', function (Blueprint $table) {
            $table->comment('ثبت‌های دبیرخانه — شماره‌گذاریِ وارده/صادرهٔ نامه');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('letter_id')->constrained('letters')->cascadeOnDelete()
                ->comment('نامهٔ مرتبط — کلید خارجی به letters');
            $table->foreignId('registry_series_id')->nullable()->constrained('registry_series')->nullOnDelete()
                ->comment('سریِ شماره‌گذاری — کلید خارجی به registry_series');
            $table->string('direction')->comment('جهت: inbound (وارده) | outbound (صادره)');
            $table->string('number')
                ->comment('شمارهٔ کاملِ ثبت — صادره درون سری یکتاست، وارده می‌تواند تکراری باشد');
            $table->string('raw_number')->nullable()
                ->comment('شمارهٔ اصلیِ نامهٔ وارده (همان‌گونه که روی نامه آمده)');
            $table->date('registered_at')->comment('تاریخِ ثبت');
            $table->foreignId('registered_by_user_id')->constrained('users')
                ->comment('ثبت‌کننده — کلید خارجی به users');
            $table->timestamps();
        });

        // ---- اتصالِ نامه به پروندهٔ مشتری (واسطِ چند‌به‌چند) ----
        Schema::create('letter_customer_links', function (Blueprint $table) {
            $table->comment('اتصالِ نامه به پرونده — جدولِ واسطِ نامه ↔ پروندهٔ مشتری');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('letter_id')->constrained('letters')->cascadeOnDelete()
                ->comment('نامهٔ مرتبط — کلید خارجی به letters');
            $table->foreignId('customer_file_id')->constrained('customer_files')->cascadeOnDelete()
                ->comment('پروندهٔ مشتریِ مرتبط — کلید خارجی به customer_files');
            $table->foreignId('linked_by_user_id')->constrained('users')
                ->comment('ایجادکنندهٔ اتصال — کلید خارجی به users');
            $table->timestamps();

            $table->unique(['letter_id', 'customer_file_id'], 'letter_customer_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('letter_customer_links');
        Schema::dropIfExists('letter_registries');
        Schema::dropIfExists('registry_series');
        Schema::dropIfExists('paraphs');
        Schema::dropIfExists('letter_recipients');
        Schema::dropIfExists('letters');
    }
};
