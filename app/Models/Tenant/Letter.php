<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\Bookmarkable;
use App\Models\Concerns\HasAttachments;
use App\Models\Concerns\HasLabels;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «نامه» — جدولِ letters در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(User)             : نویسنده.
 *  - belongsTo(Letter)           : نامهٔ والد در زنجیرهٔ پاسخ/ارجاع.
 *  - hasMany(Letter)             : پاسخ‌ها/ارجاع‌ها.
 *  - hasMany(LetterRecipient) / belongsToMany(User) : گیرندگان.
 *  - hasMany(Paraph)             : پاراف‌ها.
 *  - hasOne(LetterRegistry)      : ثبتِ دبیرخانه.
 *  - belongsToMany(CustomerFile) : پرونده‌های مشتریِ متصل.
 *  - تریت‌ها: برچسب، ضمیمه، نشان‌پذیری.
 */
class Letter extends Model
{
    use SoftDeletes;
    use HasLabels;
    use HasAttachments;
    use Bookmarkable;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_archived' => 'boolean',
            'archived_at' => 'datetime',
        ];
    }

    /** نویسندهٔ نامه. */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** نامهٔ والد در زنجیرهٔ پاسخ/ارجاع. */
    public function parentLetter(): BelongsTo
    {
        return $this->belongsTo(Letter::class, 'parent_letter_id');
    }

    /** پاسخ‌ها و ارجاع‌های این نامه. */
    public function replies(): HasMany
    {
        return $this->hasMany(Letter::class, 'parent_letter_id');
    }

    /** ردیف‌های گیرنده. */
    public function letterRecipients(): HasMany
    {
        return $this->hasMany(LetterRecipient::class);
    }

    /** کاربرانِ گیرنده. */
    public function recipients(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'letter_recipients')
            ->withPivot(['kind', 'read_at'])
            ->withTimestamps();
    }

    /** پاراف‌ها. */
    public function paraphs(): HasMany
    {
        return $this->hasMany(Paraph::class);
    }

    /** ثبتِ دبیرخانه. */
    public function registry(): HasOne
    {
        return $this->hasOne(LetterRegistry::class);
    }

    /** پرونده‌های مشتریِ متصل. */
    public function customerFiles(): BelongsToMany
    {
        return $this->belongsToMany(CustomerFile::class, 'letter_customer_links')
            ->withPivot('linked_by_user_id')->withTimestamps();
    }
}
