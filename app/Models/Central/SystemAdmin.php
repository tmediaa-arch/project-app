<?php

declare(strict_types=1);

namespace App\Models\Central;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «اپراتور پلتفرم» — جدولِ system_admins در پایگاه‌دادهٔ مرکزی.
 *
 * کاربرِ پنل مدیر سامانه؛ روی guardِ مجزای `system_admin` احراز می‌شود
 * و کاملاً از کاربرانِ مستأجر جداست.
 *
 * روابط:
 *  - hasMany(SupportTicket)    : تیکت‌های واگذارشده برای رسیدگی.
 *  - hasMany(PlatformAuditLog) : اقدام‌های ممیزی‌شده.
 *  - hasMany(PlanChange)       : تغییرات پلنِ اعمال‌شده.
 */
class SystemAdmin extends Authenticatable implements FilamentUser
{
    use CentralConnection;
    use Notifiable;

    /** اجازهٔ دسترسی به پنلِ landlord — فقط اپراتورهای فعال. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_active;
    }


    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    /** تیکت‌های واگذارشده برای رسیدگی. */
    public function assignedTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class, 'assigned_admin_id');
    }

    /** اقدام‌های ممیزی‌شده. */
    public function auditLogs(): HasMany
    {
        return $this->hasMany(PlatformAuditLog::class);
    }

    /** تغییرات پلنِ اعمال‌شده. */
    public function planChanges(): HasMany
    {
        return $this->hasMany(PlanChange::class);
    }
}
