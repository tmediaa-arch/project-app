<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «عضو پروژه» — جدولِ واسطِ project_members در پایگاه‌دادهٔ مستأجر.
 *
 * واسطِ کاربر ↔ پروژه با فیلدهای افزوده: نقش، دسترسی‌های ویژه و آخرین بازدید
 * (last_visited_at مبنایِ بجِ «تغییرات از آخرین بازدید» است).
 *
 * روابط:
 *  - belongsTo(Project) : پروژهٔ مرتبط.
 *  - belongsTo(User)    : کاربرِ عضو.
 */
class ProjectMember extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'notifications_enabled' => 'boolean',
            'gantt_readonly' => 'boolean',
            'monitoring_only' => 'boolean',
            'last_visited_at' => 'datetime',
            'joined_at' => 'datetime',
        ];
    }

    /** پروژهٔ مرتبط. */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** کاربرِ عضو. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
