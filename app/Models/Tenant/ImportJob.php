<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «کار ورود داده» — جدولِ import_jobs در پایگاه‌دادهٔ مستأجر.
 *
 * یک کارِ مهاجرتِ داده از ترلو/اکسل/CSV را دنبال می‌کند.
 *
 * روابط:
 *  - belongsTo(Project) : پروژهٔ مقصد (برای ورودِ وظایف).
 *  - belongsTo(User)    : آغازکنندهٔ ورود (initiatedBy).
 */
class ImportJob extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'column_mapping' => 'array',
            'options' => 'array',
            'errors' => 'array',
            'total_rows' => 'integer',
            'processed_rows' => 'integer',
            'success_count' => 'integer',
            'error_count' => 'integer',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    /** پروژهٔ مقصد. */
    public function targetProject(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'target_project_id');
    }

    /** آغازکنندهٔ ورود. */
    public function initiatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by_user_id');
    }
}
