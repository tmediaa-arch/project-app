<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «پرداخت» — جدولِ payments در پایگاه‌دادهٔ مرکزی.
 *
 * رابطه:
 *  - belongsTo(Invoice) : فاکتورِ مرتبط (پرداختِ جزئی هم ممکن است).
 */
class Payment extends Model
{
    use CentralConnection;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    /** فاکتورِ مرتبط. */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }
}
