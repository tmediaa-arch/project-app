<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «گزارش تماس» — جدولِ call_reports در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(CustomerFile) : پروندهٔ مرتبط.
 *  - belongsTo(User)         : ثبت‌کنندهٔ گزارش.
 */
class CallReport extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'called_at' => 'datetime',
        ];
    }

    /** پروندهٔ مرتبط. */
    public function customerFile(): BelongsTo
    {
        return $this->belongsTo(CustomerFile::class);
    }

    /** ثبت‌کنندهٔ گزارش. */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
