<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «اتصال نامه به پرونده» — جدولِ واسطِ letter_customer_links.
 *
 * روابط:
 *  - belongsTo(Letter)       : نامهٔ مرتبط.
 *  - belongsTo(CustomerFile) : پروندهٔ مشتریِ مرتبط.
 *  - belongsTo(User)         : ایجادکنندهٔ اتصال (linkedBy).
 */
class LetterCustomerLink extends Model
{
    protected $guarded = [];

    /** نامهٔ مرتبط. */
    public function letter(): BelongsTo
    {
        return $this->belongsTo(Letter::class);
    }

    /** پروندهٔ مشتریِ مرتبط. */
    public function customerFile(): BelongsTo
    {
        return $this->belongsTo(CustomerFile::class);
    }

    /** ایجادکنندهٔ اتصال. */
    public function linkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'linked_by_user_id');
    }
}
