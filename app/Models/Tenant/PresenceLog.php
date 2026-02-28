<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «سابقهٔ حضور» — جدولِ presence_logs در پایگاه‌دادهٔ مستأجر.
 *
 * بازه‌های حضورِ آنلاینِ هر کاربر برای مانیتورینگ تیم.
 *
 * رابطه:
 *  - belongsTo(User) : کاربرِ مرتبط.
 */
class PresenceLog extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    /** کاربرِ مرتبط. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
