<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «عضو گفتگو» — جدولِ واسطِ conversation_members در پایگاه‌دادهٔ مستأجر.
 *
 * واسطِ کاربر ↔ گفتگو؛ last_read_message_id مبنایِ شمارشِ پیامِ نخوانده است.
 *
 * روابط:
 *  - belongsTo(Conversation) : گفتگوی مرتبط.
 *  - belongsTo(User)         : کاربرِ عضو.
 *  - belongsTo(Message)      : آخرین پیامِ خوانده‌شده.
 */
class ConversationMember extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'notifications_enabled' => 'boolean',
            'joined_at' => 'datetime',
        ];
    }

    /** گفتگوی مرتبط. */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /** کاربرِ عضو. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** آخرین پیامِ خوانده‌شده. */
    public function lastReadMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'last_read_message_id');
    }
}
