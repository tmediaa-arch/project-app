<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «رسید خواندن» — جدولِ واسطِ message_read_receipts در پایگاه‌دادهٔ مستأجر.
 *
 * چه کسی و چه زمانی پیام را خواند. این جدول timestamps استاندارد ندارد.
 *
 * روابط:
 *  - belongsTo(Message) : پیامِ مرتبط.
 *  - belongsTo(User)    : کاربرِ خواننده.
 */
class MessageReadReceipt extends Model
{
    public $timestamps = false;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /** پیامِ مرتبط. */
    public function message(): BelongsTo
    {
        return $this->belongsTo(Message::class);
    }

    /** کاربرِ خواننده. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
