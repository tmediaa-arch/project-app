<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «پیام تیکت» — جدولِ support_messages در پایگاه‌دادهٔ مرکزی.
 *
 * نویسندهٔ پیام بسته به author_type یا کاربرِ مستأجر است یا اپراتور.
 *
 * رابطه:
 *  - belongsTo(SupportTicket) : تیکتِ مرتبط.
 */
class SupportMessage extends Model
{
    use CentralConnection;

    protected $guarded = [];

    /** تیکتِ مرتبط. */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'support_ticket_id');
    }
}
