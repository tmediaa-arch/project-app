<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «عضو پرونده» — جدولِ واسطِ customer_file_members در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(CustomerFile) : پروندهٔ مرتبط.
 *  - belongsTo(User)         : کاربرِ عضو.
 */
class CustomerFileMember extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
        ];
    }

    /** پروندهٔ مرتبط. */
    public function customerFile(): BelongsTo
    {
        return $this->belongsTo(CustomerFile::class);
    }

    /** کاربرِ عضو. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
