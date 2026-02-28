<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل «فاز» — جدولِ phases در پایگاه‌دادهٔ مستأجر.
 *
 * گروه‌بندیِ مرتبِ وظایف در نمای گانت.
 *
 * روابط:
 *  - belongsTo(Project) : پروژهٔ مرتبط.
 *  - hasMany(Task)      : وظایفِ این فاز.
 */
class Phase extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
        ];
    }

    /** پروژهٔ مرتبط. */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** وظایفِ این فاز. */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }
}
