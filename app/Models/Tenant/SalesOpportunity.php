<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\HasLabels;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «فرصت فروش» — جدولِ sales_opportunities در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(CustomerFile) : پروندهٔ مرتبط.
 *  - belongsTo(User)         : فردِ مسئول (owner).
 *  - تریت: برچسب (با فضای‌نامِ sales_opportunity).
 */
class SalesOpportunity extends Model
{
    use SoftDeletes;
    use HasLabels;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'probability' => 'integer',
        ];
    }

    /** ارزشِ وزنیِ مشتق = ارزشِ اسمی × احتمال ÷ ۱۰۰. */
    protected function weightedValue(): Attribute
    {
        return Attribute::make(
            get: fn (): float => round(((float) $this->value) * $this->probability / 100, 2),
        );
    }

    /** پروندهٔ مرتبط. */
    public function customerFile(): BelongsTo
    {
        return $this->belongsTo(CustomerFile::class);
    }

    /** فردِ مسئولِ فرصت. */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
