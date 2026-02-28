<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «ستون بُرد» — جدولِ board_columns در پایگاه‌دادهٔ مستأجر.
 *
 * هر ستون درصد پیشرفتِ خود را کش می‌کند (برای نمودارِ هر ستون).
 * ستون فقط در صورتِ خالی‌بودن قابلِ حذف است.
 *
 * روابط:
 *  - belongsTo(Board) : بُردِ مرتبط.
 *  - hasMany(Task)    : وظایفِ درونِ این ستون.
 */
class BoardColumn extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'progress_percent' => 'decimal:2',
            'is_done_column' => 'boolean',
        ];
    }

    /** بُردِ مرتبط. */
    public function board(): BelongsTo
    {
        return $this->belongsTo(Board::class);
    }

    /** وظایفِ درونِ این ستون. */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class)->orderBy('board_position');
    }
}
