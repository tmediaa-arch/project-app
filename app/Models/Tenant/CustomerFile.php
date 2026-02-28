<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\HasActivityLogs;
use App\Models\Concerns\HasAttachments;
use App\Models\Concerns\HasLabels;
use App\Models\Concerns\Pinnable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «پروندهٔ مشتری» — جدولِ customer_files در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(User)                  : سازنده.
 *  - hasMany(PhoneNumber/Representative/CallReport/SalesOpportunity/FinancialDocument).
 *  - belongsToMany(User)              : اعضای پرونده (customer_file_members).
 *  - hasOne(Conversation)             : گروهِ گفتگوی مشتری.
 *  - belongsToMany(Letter)            : نامه‌های متصل (letter_customer_links).
 *  - تریت‌ها: برچسب، ضمیمه، لاگ فعالیت، پین‌پذیری.
 */
class CustomerFile extends Model
{
    use SoftDeletes;
    use HasLabels;
    use HasAttachments;
    use HasActivityLogs;
    use Pinnable;

    protected $guarded = [];

    /** سازندهٔ پرونده. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /** اعضای پرونده. */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'customer_file_members')
            ->withPivot('role')->withTimestamps();
    }

    /** شماره تلفن‌ها. */
    public function phoneNumbers(): HasMany
    {
        return $this->hasMany(PhoneNumber::class);
    }

    /** نمایندگان. */
    public function representatives(): HasMany
    {
        return $this->hasMany(Representative::class);
    }

    /** گزارش‌های تماس. */
    public function callReports(): HasMany
    {
        return $this->hasMany(CallReport::class);
    }

    /** فرصت‌های فروش. */
    public function salesOpportunities(): HasMany
    {
        return $this->hasMany(SalesOpportunity::class);
    }

    /** اسناد مالی. */
    public function financialDocuments(): HasMany
    {
        return $this->hasMany(FinancialDocument::class);
    }

    /** گروهِ گفتگوی مشتری. */
    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class)->where('type', 'customer_group');
    }

    /** نامه‌های متصل به این پرونده. */
    public function letters(): BelongsToMany
    {
        return $this->belongsToMany(Letter::class, 'letter_customer_links')
            ->withPivot('linked_by_user_id')->withTimestamps();
    }
}
