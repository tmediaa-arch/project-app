<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\Pinnable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «گفتگو» — جدولِ conversations در پایگاه‌دادهٔ مستأجر.
 *
 * موجودیتِ پایهٔ همهٔ ظرف‌های پیام‌رسانی. گروهِ پروژه و گروهِ مشتری
 * تخصصِ همین مدل‌اند (project_id / customer_file_id پر می‌شود).
 *
 * روابط:
 *  - belongsTo(User)               : سازنده.
 *  - belongsTo(Project)            : پروژهٔ مرتبط (در گروهِ پروژه).
 *  - belongsTo(CustomerFile)       : پروندهٔ مرتبط (در گروهِ مشتری).
 *  - hasMany(ConversationMember) / belongsToMany(User) : اعضا.
 *  - hasMany(Message)              : پیام‌ها.
 *  - hasMany(Poll)                 : نظرسنجی‌ها.
 *  - تریت: پین‌پذیری.
 */
class Conversation extends Model
{
    use SoftDeletes;
    use Pinnable;

    protected $guarded = [];

    /** سازندهٔ گفتگو. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /** پروژهٔ مرتبط. */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** پروندهٔ مشتریِ مرتبط. */
    public function customerFile(): BelongsTo
    {
        return $this->belongsTo(CustomerFile::class);
    }

    /** پیامِ سنجاق‌شدهٔ گفتگو. */
    public function pinnedMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'pinned_message_id');
    }

    /** ردیف‌های عضویت. */
    public function conversationMembers(): HasMany
    {
        return $this->hasMany(ConversationMember::class);
    }

    /** کاربرانِ عضو. */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'conversation_members')
            ->withPivot(['role', 'notifications_enabled', 'last_read_message_id'])
            ->withTimestamps();
    }

    /** پیام‌های گفتگو. */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /** آخرین پیام برای پیش‌نمایش در فهرستِ گفتگوها. */
    public function latestMessage(): HasOne
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    /** نظرسنجی‌های گفتگو. */
    public function polls(): HasMany
    {
        return $this->hasMany(Poll::class);
    }
}
