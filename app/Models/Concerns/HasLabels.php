<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Tenant\Label;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

/**
 * تریتِ «برچسب‌پذیری».
 *
 * مدل‌هایی که این تریت را به‌کار می‌گیرند، از طریقِ جدولِ واسطِ چندریختیِ
 * labelables به برچسب‌ها متصل می‌شوند. برای افزودنِ برچسب به یک ماژولِ
 * جدید، تنها کافی است این تریت روی مدلِ آن استفاده شود — بدونِ مهاجرت.
 */
trait HasLabels
{
    /** برچسب‌های متصل به این موجودیت. */
    public function labels(): MorphToMany
    {
        return $this->morphToMany(Label::class, 'labelable');
    }
}
