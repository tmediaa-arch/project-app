<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Tenant\Mention;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * تریتِ «منشن‌پذیری».
 *
 * اتصالِ چندریختیِ منشن‌ها به مدل (پیام، وظیفه، گزارش).
 */
trait HasMentions
{
    /** منشن‌های درونِ این موجودیت. */
    public function mentions(): MorphMany
    {
        return $this->morphMany(Mention::class, 'mentionable');
    }
}
