<?php

declare(strict_types=1);

namespace App\Models\Central;

use Stancl\Tenancy\Database\Models\Domain as BaseDomain;

/**
 * مدل «دامنه» — جدولِ domains در پایگاه‌دادهٔ مرکزی.
 *
 * نگاشتِ یک میزبانِ HTTP (زیردامنه یا دامنهٔ سفارشی) به یک مستأجر.
 *
 * رابطه:
 *  - belongsTo(Tenant) : مستأجرِ مالکِ دامنه (از مدلِ پایهٔ Stancl).
 */
class Domain extends BaseDomain
{
    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'verified_at' => 'datetime',
        ];
    }
}
