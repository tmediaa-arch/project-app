<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Tenant\Pin;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * تریتِ «پین‌پذیری».
 *
 * اتصالِ چندریختیِ پین‌ها به مدل (پروژه، گفتگو، پروندهٔ مشتری).
 * قاعدهٔ «حداکثر ۳ پین به‌ازای هر نوع» در لایهٔ سرویس اعمال می‌شود.
 */
trait Pinnable
{
    /** پین‌های این موجودیت. */
    public function pins(): MorphMany
    {
        return $this->morphMany(Pin::class, 'pinnable');
    }
}
