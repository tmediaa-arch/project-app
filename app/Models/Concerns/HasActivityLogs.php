<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Tenant\ActivityLog;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * تریتِ «ممیزی‌پذیری».
 *
 * اتصالِ چندریختیِ لاگ فعالیت/تغییرات به مدل از طریقِ جدولِ activity_logs.
 * سابقهٔ وظیفه، لاگ تنظیماتِ پروژه و سابقهٔ پرونده/صورتجلسه با همین تریت.
 */
trait HasActivityLogs
{
    /** لاگ‌های فعالیتِ این موجودیت. */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }
}
