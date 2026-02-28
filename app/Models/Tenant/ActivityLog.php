<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * مدل «لاگ فعالیت» — جدولِ activity_logs در پایگاه‌دادهٔ مستأجر.
 *
 * ممیزیِ چندریختی: سابقهٔ وظیفه، لاگ تنظیماتِ پروژه، سابقهٔ پرونده و
 * صورتجلسه. ستونِ changes ({before, after}) مبنایِ بازگردانی است.
 * فقط ستونِ created_at دارد.
 *
 * روابط:
 *  - morphTo(subject) : موجودیتِ موضوعِ تغییر (چندریختی).
 *  - belongsTo(User)  : کاربرِ انجام‌دهنده (actor).
 */
class ActivityLog extends Model
{
    /** فقط ستونِ created_at دارد. */
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'changes' => 'array',
            'is_revertable' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    /** موجودیتِ موضوعِ تغییر (چندریختی). */
    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    /** کاربرِ انجام‌دهندهٔ تغییر. */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
