<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * عضویتِ کاربر در یک میزکار — جدولِ user_workspace_memberships در central.
 *
 * نگاشتِ (mobile, tenant_id) → (user_id داخلِ tenant) برای پشتیبانیِ
 * چند-میزکاری از یک هویتِ موبایل (آیتم #1).
 */
class UserWorkspaceMembership extends Model
{
    use CentralConnection;

    protected $table = 'user_workspace_memberships';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'last_accessed_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }
}
