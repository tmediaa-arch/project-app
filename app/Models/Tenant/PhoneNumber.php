<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «شماره تلفن» — جدولِ phone_numbers در پایگاه‌دادهٔ مستأجر.
 *
 * رابطه:
 *  - belongsTo(CustomerFile) : پروندهٔ مرتبط.
 */
class PhoneNumber extends Model
{
    protected $guarded = [];

    /** پروندهٔ مرتبط. */
    public function customerFile(): BelongsTo
    {
        return $this->belongsTo(CustomerFile::class);
    }
}
