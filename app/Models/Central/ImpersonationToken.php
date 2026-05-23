<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * توکنِ impersonation در پایگاه‌دادهٔ مرکزی — یک‌بارمصرف، TTL ۱۵ دقیقه.
 */
class ImpersonationToken extends Model
{
    use CentralConnection;

    protected $table = 'impersonation_tokens';
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'consumed_at' => 'datetime',
        ];
    }
}
