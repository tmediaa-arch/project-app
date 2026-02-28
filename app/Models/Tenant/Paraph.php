<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «پاراف» — جدولِ paraphs در پایگاه‌دادهٔ مستأجر.
 *
 * یادداشت/پاسخ روی نامه یا بخشی از آن.
 *
 * روابط:
 *  - belongsTo(Letter) : نامهٔ مرتبط.
 *  - belongsTo(User)   : نویسندهٔ پاراف.
 */
class Paraph extends Model
{
    protected $guarded = [];

    /** نامهٔ مرتبط. */
    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    /** نویسندهٔ پاراف. */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
