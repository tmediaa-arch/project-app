<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «لاگ ممیزی پلتفرم» — جدولِ platform_audit_logs در پایگاه‌دادهٔ مرکزی.
 *
 * هر دسترسیِ اپراتور به دادهٔ مشتری و هر impersonation را ثبت می‌کند.
 *
 * روابط:
 *  - belongsTo(SystemAdmin) : اپراتورِ انجام‌دهنده.
 *  - belongsTo(Tenant)      : مستأجرِ هدف.
 */
class PlatformAuditLog extends Model
{
    use CentralConnection;

    /** فقط ستونِ created_at دارد. */
    public const UPDATED_AT = null;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    /** اپراتورِ انجام‌دهندهٔ اقدام. */
    public function systemAdmin(): BelongsTo
    {
        return $this->belongsTo(SystemAdmin::class);
    }

    /** مستأجرِ هدف. */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
