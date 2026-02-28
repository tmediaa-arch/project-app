<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل «سری شماره‌گذاری» — جدولِ registry_series در پایگاه‌دادهٔ مستأجر.
 *
 * سریِ شماره‌گذاریِ دبیرخانه (وارده/صادره)؛ next_number خودافزاینده است.
 *
 * رابطه:
 *  - hasMany(LetterRegistry) : ثبت‌های انجام‌شده با این سری.
 */
class RegistrySeries extends Model
{
    protected $table = 'registry_series';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'next_number' => 'integer',
        ];
    }

    /** ثبت‌های انجام‌شده با این سری. */
    public function registries(): HasMany
    {
        return $this->hasMany(LetterRegistry::class);
    }
}
