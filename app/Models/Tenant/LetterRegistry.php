<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «ثبت دبیرخانه» — جدولِ letter_registries در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(Letter)         : نامهٔ مرتبط.
 *  - belongsTo(RegistrySeries) : سریِ شماره‌گذاری.
 *  - belongsTo(User)           : ثبت‌کننده (registeredBy).
 */
class LetterRegistry extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'registered_at' => 'date',
        ];
    }

    /** نامهٔ مرتبط. */
    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    /** سریِ شماره‌گذاری. */
    public function series(): BelongsTo
    {
        return $this->belongsTo(RegistrySeries::class, 'registry_series_id');
    }

    /** ثبت‌کننده. */
    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by_user_id');
    }
}
