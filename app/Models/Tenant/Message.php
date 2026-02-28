<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\Bookmarkable;
use App\Models\Concerns\HasAttachments;
use App\Models\Concerns\HasMentions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «پیام» — جدولِ messages در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(Conversation)        : گفتگوی مرتبط.
 *  - belongsTo(User)                : فرستنده.
 *  - belongsTo(Message)             : پیامِ پاسخ‌داده‌شده (replyTo) و مبدأِ بازارسال.
 *  - hasMany(MessageReadReceipt)    : رسیدهای خواندن.
 *  - تریت‌ها: ضمیمه، منشن، نشان‌پذیری.
 */
class Message extends Model
{
    use SoftDeletes;
    use HasAttachments;
    use HasMentions;
    use Bookmarkable;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'edited_at' => 'datetime',
        ];
    }

    /** گفتگوی مرتبط. */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /** فرستندهٔ پیام. */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /** پیامی که این پیام پاسخِ آن است. */
    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'reply_to_id');
    }

    /** پیامِ مبدأ در صورتِ بازارسال. */
    public function forwardedFrom(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'forwarded_from_id');
    }

    /** رسیدهای خواندن. */
    public function readReceipts(): HasMany
    {
        return $this->hasMany(MessageReadReceipt::class);
    }
}
