<?php

declare(strict_types=1);

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Stancl\Tenancy\Database\Concerns\CentralConnection;

/**
 * مدل «پلن» — جدولِ plans در پایگاه‌دادهٔ مرکزی.
 *
 * تعریفِ بسته‌های اشتراک؛ هر پلن هم پیکربندیِ ویژگی‌ها (feature_flags)
 * و هم اطلاعات مالی را در خود دارد. ستونِ tier ترتیبِ ارتقا را می‌سازد.
 *
 * روابط:
 *  - hasMany(Subscription) : اشتراک‌های خریداری‌شده از این پلن.
 *  - hasMany(Tenant)       : مستأجرهایی که اکنون این پلن را دارند.
 */
class Plan extends Model
{
    use CentralConnection;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'tier' => 'integer',
            'price' => 'decimal:2',
            'user_limit' => 'integer',
            'storage_quota_bytes' => 'integer',
            'feature_flags' => 'array',
            'is_active' => 'boolean',
            'is_public' => 'boolean',
        ];
    }

    /** اشتراک‌های خریداری‌شده از این پلن. */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    /** مستأجرهایی که اکنون این پلن را دارند. */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class);
    }

    /** آیا ویژگیِ مشخص در این پلن فعال است؟ */
    public function hasFeature(string $key): bool
    {
        return (bool) ($this->feature_flags[$key] ?? false);
    }
}
