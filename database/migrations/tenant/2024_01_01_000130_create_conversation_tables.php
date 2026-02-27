<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ماژول گفتگو — پایگاه‌دادهٔ مستأجر.
 *
 * conversations          : موجودیتِ پایهٔ همهٔ ظرف‌های گفتگو (چت دونفره،
 *                          گروه، کانال، گروهِ پروژه، گروهِ مشتری، دستیار).
 * conversation_members   : جدولِ واسطِ کاربر ↔ گفتگو (با نقش و آخرین پیامِ خوانده‌شده).
 * messages               : پیام‌های هر گفتگو (متنی و غیرمتنی، پاسخ، بازارسال).
 * message_read_receipts  : جدولِ واسطِ پیام ↔ کاربر — رسیدِ خواندن.
 *
 * مدل‌ها: App\Models\Tenant\{Conversation, ConversationMember, Message, MessageReadReceipt}.
 * روابط: Conversation hasMany(Message)/belongsToMany(User)، belongsTo(Project)/belongsTo(CustomerFile)؛
 *        گروهِ پروژه و گروهِ مشتری، تخصصِ همین جدول‌اند (project_id / customer_file_id پر می‌شود).
 */
return new class extends Migration
{
    public function up(): void
    {
        // ---- گفتگوها ----
        Schema::create('conversations', function (Blueprint $table) {
            $table->comment('گفتگوها — موجودیتِ پایهٔ همهٔ ظرف‌های پیام‌رسانی');

            $table->id()->comment('شناسهٔ یکتا');
            $table->string('type')
                ->comment('نوع: direct | group | channel | project_group | customer_group | assistant');
            $table->string('title')->nullable()->comment('عنوانِ گفتگو (برای گروه/کانال)');
            $table->string('icon_path')->nullable()->comment('مسیرِ آیکونِ گفتگو');
            $table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('سازندهٔ گفتگو — کلید خارجی به users');
            $table->foreignId('project_id')->nullable()->constrained('projects')->cascadeOnDelete()
                ->comment('پروژهٔ مرتبط — پر می‌شود اگر گروهِ پروژه باشد (کلید خارجی به projects)');
            $table->foreignId('customer_file_id')->nullable()->constrained('customer_files')->cascadeOnDelete()
                ->comment('پروندهٔ مشتریِ مرتبط — پر می‌شود اگر گروهِ مشتری باشد (کلید خارجی به customer_files)');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم');
        });

        // ---- اعضای گفتگو (واسط کاربر ↔ گفتگو) ----
        Schema::create('conversation_members', function (Blueprint $table) {
            $table->comment('اعضای گفتگو — جدولِ واسطِ کاربر ↔ گفتگو');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete()
                ->comment('گفتگوی مرتبط — کلید خارجی به conversations');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ عضو — کلید خارجی به users');
            $table->string('role')->default('member')
                ->comment('نقش در گفتگو: member | admin — در کانال فقط ادمین پیام می‌دهد');
            $table->boolean('notifications_enabled')->default(true)
                ->comment('فعال‌بودنِ اعلانِ این گفتگو برای کاربر');
            $table->unsignedBigInteger('last_read_message_id')->nullable()->index()
                ->comment('آخرین پیامِ خوانده‌شده — مبنای شمارشِ پیامِ نخوانده (ارجاع به messages)');
            $table->timestamp('joined_at')->nullable()->comment('زمان عضویت');
            $table->timestamps();

            $table->unique(['conversation_id', 'user_id']);
        });

        // ---- پیام‌ها ----
        Schema::create('messages', function (Blueprint $table) {
            $table->comment('پیام‌ها — پیام‌های هر گفتگو؛ رابطه: belongsTo(Conversation)');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('conversation_id')->constrained('conversations')->cascadeOnDelete()
                ->comment('گفتگوی مرتبط — کلید خارجی به conversations');
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete()
                ->comment('فرستنده — کلید خارجی به users (در پیامِ سیستمی خالی است)');
            $table->string('type')->default('text')
                ->comment('نوع پیام: text | image | video | file | voice | emoji | poll | system');
            $table->text('body')->nullable()->comment('متنِ پیام (یا کپشن برای رسانه)');
            $table->foreignId('reply_to_id')->nullable()->constrained('messages')->nullOnDelete()
                ->comment('پیامی که این پیام پاسخِ آن است — خودارجاع به messages');
            $table->foreignId('forwarded_from_id')->nullable()->constrained('messages')->nullOnDelete()
                ->comment('پیامِ مبدأ در صورتِ بازارسال — خودارجاع به messages');
            $table->timestamp('edited_at')->nullable()->comment('زمان آخرین ویرایش');
            $table->timestamps();
            $table->softDeletes()->comment('حذف نرم');
        });

        // ---- رسیدهای خواندن (واسط پیام ↔ کاربر) ----
        Schema::create('message_read_receipts', function (Blueprint $table) {
            $table->comment('رسیدهای خواندن — جدولِ واسطِ پیام ↔ کاربر؛ چه کسی و چه زمانی پیام را خواند');

            $table->id()->comment('شناسهٔ یکتا');
            $table->foreignId('message_id')->constrained('messages')->cascadeOnDelete()
                ->comment('پیامِ مرتبط — کلید خارجی به messages');
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete()
                ->comment('کاربرِ خواننده — کلید خارجی به users');
            $table->timestamp('read_at')->comment('زمان خواندنِ پیام');

            $table->unique(['message_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('message_read_receipts');
        Schema::dropIfExists('messages');
        Schema::dropIfExists('conversation_members');
        Schema::dropIfExists('conversations');
    }
};
