<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «فاکتور» — جدولِ invoices در پایگاه‌دادهٔ مرکزی.
 *
 * روابط:
 *  - belongsTo(Tenant)       : مستأجرِ مرتبط.
 *  - belongsTo(Subscription) : اشتراکِ مرتبط.
 *  - hasMany(Payment)        : پرداخت‌های ثبت‌شده در برابرِ فاکتور.
 */
class Invoice extends Model
{
    use CentralConnection;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'issued_at' => 'date',
            'due_at' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    /** مستأجرِ مرتبط. */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** اشتراکِ مرتبط. */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    /** پرداخت‌های این فاکتور. */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}
