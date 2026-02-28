<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «نماینده» — جدولِ representatives در پایگاه‌دادهٔ مستأجر.
 *
 * مخاطبِ سازمانِ مشتری.
 *
 * رابطه:
 *  - belongsTo(CustomerFile) : پروندهٔ مرتبط.
 */
class Representative extends Model
{
    protected $guarded = [];

    /** پروندهٔ مرتبط. */
    public function customerFile(): BelongsTo
    {
        return $this->belongsTo(CustomerFile::class);
    }
}
