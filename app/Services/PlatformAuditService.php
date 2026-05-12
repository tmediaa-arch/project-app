<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Central\PlatformAuditLog;
use App\Models\Central\Tenant;
use Illuminate\Support\Facades\Request;

/**
 * سرویسِ ثبتِ لاگِ ممیزی — تک‌نقطهٔ ثبتِ همهٔ اقدام‌های اپراتور.
 *
 * هر فراخوانیِ این سرویس یک رکورد در `platform_audit_logs` (پایگاه‌دادهٔ
 * مرکزی) ایجاد می‌کند. اقدام‌های شناخته‌شده:
 *  - viewed_data        : مشاهدهٔ دادهٔ مشتری
 *  - impersonated       : ورود به‌جای مشتری
 *  - suspended_tenant   : تعلیقِ میزکار
 *  - deactivated_tenant : غیرفعال‌سازی
 *  - activated_tenant   : فعال‌سازی
 *  - changed_plan       : تغییرِ پلن
 *  - provisioned_tenant : تأمینِ میزکار
 */
class PlatformAuditService
{
    /**
     * @param  array<string, mixed>  $metadata
     */
    public function log(
        string $action,
        ?string $tenantId = null,
        ?string $reason = null,
        ?string $subjectType = null,
        ?int $subjectId = null,
        array $metadata = [],
    ): PlatformAuditLog {
        return PlatformAuditLog::create([
            'system_admin_id' => auth()->id() ?? 0,
            'tenant_id' => $tenantId,
            'action' => $action,
            'subject_type' => $subjectType,
            'subject_id' => $subjectId,
            'reason' => $reason,
            'ip_address' => Request::ip(),
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }

    /** میان‌بر — ثبتِ مشاهدهٔ دادهٔ یک مشتری. */
    public function logViewed(Tenant $tenant, ?string $reason = null): void
    {
        $this->log('viewed_data', $tenant->id, $reason);
    }
}
