<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «برند» (سفیدبرچسب) — جدولِ branding در پایگاه‌دادهٔ مرکزی.
 *
 * پیکربندیِ ظاهرِ سفیدبرچسبِ هر مستأجر؛ عمداً مرکزی است تا صفحاتِ
 * پیش‌از‌ورود هم بتوانند با برندِ درست رندر شوند.
 *
 * رابطه:
 *  - belongsTo(Tenant) : مستأجرِ صاحبِ این برند (یک‌به‌یک).
 */
class Branding extends Model
{
    use CentralConnection;

    protected $table = 'branding';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'show_powered_by' => 'boolean',
        ];
    }

    /** مستأجرِ صاحبِ برند. */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
