<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «درخواستِ ثبت‌نام» — جدولِ signup_requests در پایگاه‌دادهٔ مرکزی.
 *
 * رکوردهای فلوی ثبت‌نامِ self-service که در انتظارِ بررسیِ مدیر سامانه‌اند.
 * مدیر سامانه از روی این رکورد، یک Tenant جدید، اکانتِ مالک و اشتراکِ
 * پلنِ اولیه را provision می‌کند.
 *
 * وضعیت‌ها: pending | provisioned | rejected
 */
class SignupRequest extends Model
{
    use CentralConnection;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'processed_at' => 'datetime',
        ];
    }
}
