<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\HasLabels;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «سند مالی» — جدولِ financial_documents در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(CustomerFile) : پروندهٔ مرتبط.
 *  - تریت: برچسب (با فضای‌نامِ financial_document).
 */
class FinancialDocument extends Model
{
    use SoftDeletes;
    use HasLabels;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'document_date' => 'date',
        ];
    }

    /** پروندهٔ مرتبط. */
    public function customerFile(): BelongsTo
    {
        return $this->belongsTo(CustomerFile::class);
    }
}
