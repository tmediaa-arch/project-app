<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «اعطای مجوز ریز» — جدولِ permission_grants در پایگاه‌دادهٔ مستأجر.
 *
 * مجوزهای ریزدانه (دبیرخانه، CRM، مانیتورینگ، ساختِ کانال و …) که مستقل
 * از نقشِ درشتِ کاربر (owner/admin/member/guest) به او اعطا می‌شوند.
 * پوششِ نیازمندیِ F-WS-8.
 *
 * روابط:
 *  - belongsTo(User) : کاربرِ دارندهٔ مجوز و اعطاکنندهٔ آن (grantedBy).
 */
class PermissionGrant extends Model
{
    protected $guarded = [];

    /** کاربرِ دارندهٔ این مجوز. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** اعطاکنندهٔ مجوز. */
    public function grantedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by_user_id');
    }
}
