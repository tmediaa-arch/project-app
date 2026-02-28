<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «تغییر پلن» — جدولِ plan_changes در پایگاه‌دادهٔ مرکزی.
 *
 * رکوردِ ممیزیِ هر تغییر پلن. change_type هرگز downgrade نمی‌شود
 * (ارتقای یک‌طرفه).
 *
 * روابط:
 *  - belongsTo(Tenant)      : مستأجرِ مرتبط.
 *  - belongsTo(Plan)        : پلنِ پیشین (fromPlan) و پلنِ جدید (toPlan).
 *  - belongsTo(SystemAdmin) : اپراتورِ اعمال‌کنندهٔ تغییر.
 */
class PlanChange extends Model
{
    use CentralConnection;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'changed_at' => 'datetime',
        ];
    }

    /** مستأجرِ مرتبط. */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /** پلنِ پیشین. */
    public function fromPlan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'from_plan_id');
    }

    /** پلنِ جدید. */
    public function toPlan(): BelongsTo
    {
        return $this->belongsTo(Plan::class, 'to_plan_id');
    }

    /** اپراتورِ اعمال‌کنندهٔ تغییر. */
    public function systemAdmin(): BelongsTo
    {
        return $this->belongsTo(SystemAdmin::class);
    }
}
