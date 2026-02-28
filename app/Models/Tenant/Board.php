<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل «بُرد» — جدولِ boards در پایگاه‌دادهٔ مستأجر.
 *
 * بُردِ کانبانِ هر پروژه؛ درصد پیشرفتِ کلِ بُرد را کش می‌کند.
 *
 * روابط:
 *  - belongsTo(Project)    : پروژهٔ مالکِ بُرد (یک‌به‌یک).
 *  - hasMany(BoardColumn)  : ستون‌های بُرد.
 */
class Board extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'progress_percent' => 'decimal:2',
        ];
    }

    /** پروژهٔ مالکِ بُرد. */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** ستون‌های بُرد. */
    public function columns(): HasMany
    {
        return $this->hasMany(BoardColumn::class)->orderBy('position');
    }
}
