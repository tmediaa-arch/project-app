<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * مدل «ضمیمه» — جدولِ attachments در پایگاه‌دادهٔ مستأجر.
 *
 * فایلِ چندریختیِ متصل به پیام/وظیفه/نامه/یادداشت/گزارش و … .
 *
 * روابط:
 *  - morphTo(attachable) : موجودیتِ صاحبِ ضمیمه (چندریختی).
 *  - belongsTo(User)     : آپلودکننده.
 *  - belongsTo(Task)     : وظیفهٔ پیگیریِ متصل (در صورتِ ضمیمهٔ وظیفه‌ای).
 */
class Attachment extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_followup_task' => 'boolean',
            'size_bytes' => 'integer',
        ];
    }

    /** موجودیتِ صاحبِ ضمیمه (چندریختی). */
    public function attachable(): MorphTo
    {
        return $this->morphTo();
    }

    /** آپلودکننده. */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    /** وظیفهٔ پیگیریِ متصل. */
    public function linkedTask(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'linked_task_id');
    }
}
