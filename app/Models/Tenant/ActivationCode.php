<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

/**
 * مدل «کد فعال‌سازی» — جدولِ activation_codes در پایگاه‌دادهٔ مستأجر.
 *
 * کدهای یک‌بارمصرفِ پیامکی (OTP) برای ورود دومرحله‌ای، بازیابیِ رمز و دعوت.
 * این موجودیت رابطهٔ مستقیمی با مدل‌های دیگر ندارد (با شمارهٔ موبایل کار می‌کند).
 */
class ActivationCode extends Model
{
    protected $guarded = [];

    protected $hidden = [
        'code_hash',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'consumed_at' => 'datetime',
            'attempts' => 'integer',
        ];
    }
}
