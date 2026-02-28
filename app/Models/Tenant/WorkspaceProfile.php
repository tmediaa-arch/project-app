<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * مدل «مشخصات میزکار» — جدولِ workspace_profile در پایگاه‌دادهٔ مستأجر.
 *
 * ردیفِ تک‌نمونه‌ایِ تنظیماتِ سطح‌سازمانِ میزکار.
 *
 * رابطه:
 *  - belongsTo(User) : مالکِ میزکار (مالکیت قابلِ انتقال است).
 */
class WorkspaceProfile extends Model
{
    /** نامِ جدول غیرِقاعده‌ای (مفرد، تک‌نمونه‌ای). */
    protected $table = 'workspace_profile';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    /** مالکِ میزکار. */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_user_id');
    }
}
