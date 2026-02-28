<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Models\Tenant\Attachment;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * تریتِ «ضمیمه‌پذیری».
 *
 * اتصالِ چندریختیِ فایل‌های ضمیمه به مدل از طریقِ جدولِ attachments.
 */
trait HasAttachments
{
    /** ضمیمه‌های این موجودیت. */
    public function attachments(): MorphMany
    {
        return $this->morphMany(Attachment::class, 'attachable');
    }
}
