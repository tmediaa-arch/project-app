<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * مدل «پین» — جدولِ pins در پایگاه‌دادهٔ مستأجر.
 *
 * واسطِ چندریختیِ کاربر ↔ پروژه/گفتگو/پروندهٔ مشتری. فقط created_at دارد.
 * قاعدهٔ «حداکثر ۳ پین به‌ازای هر نوع» در لایهٔ سرویس اعمال می‌شود.
 *
 * روابط:
 *  - belongsTo(User)     : کاربرِ صاحبِ پین.
 *  - morphTo(pinnable)   : موجودیتِ پین‌شده (چندریختی).
 */
class Pin extends Model
{
    /** فقط ستونِ created_at دارد. */
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    /** کاربرِ صاحبِ پین. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** موجودیتِ پین‌شده (چندریختی). */
    public function pinnable(): MorphTo
    {
        return $this->morphTo();
    }
}
