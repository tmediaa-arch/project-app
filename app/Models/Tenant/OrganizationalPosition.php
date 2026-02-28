<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل «سمت سازمانی» — جدولِ organizational_positions در پایگاه‌دادهٔ مستأجر.
 *
 * رابطه:
 *  - hasMany(User) : کاربرانِ دارای این سمت.
 */
class OrganizationalPosition extends Model
{
    protected $guarded = [];

    /** کاربرانِ دارای این سمت. */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
