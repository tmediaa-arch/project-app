<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «اشتراک» (لایسنس) — جدولِ subscriptions در پایگاه‌دادهٔ مرکزی.
 *
 * نمونهٔ خریداری‌شده و فعالِ یک پلن برای یک مستأجر.
 *
 * روابط:
 *  - belongsTo(Tenant)  : مستأجرِ صاحبِ اشتراک.
 *  - belongsTo(Plan)    : پلنِ خریداری‌شده.
 *  - hasMany(Invoice)   : فاکتورهای صادرشده بابتِ این اشتراک.
 */
class Subscription extends Model
{
    use CentralConnection;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'expires_at' => 'date',
            'cancelled_at' => 'datetime',
        ];
    }

    /** مستأجرِ صاحبِ اشتراک. */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** پلنِ خریداری‌شده. */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /** فاکتورهای این اشتراک. */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
