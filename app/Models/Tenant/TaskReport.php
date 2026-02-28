<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\HasAttachments;
use App\Models\Concerns\HasMentions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * مدل «گزارش وظیفه» — جدولِ task_reports در پایگاه‌دادهٔ مستأجر.
 *
 * گزارشِ پیشرفت روی وظیفه؛ گزارش‌ها قابلِ پاسخ‌اند و می‌توانند منشن داشته باشند.
 *
 * روابط:
 *  - belongsTo(Task)       : وظیفهٔ مرتبط.
 *  - belongsTo(User)       : نویسنده.
 *  - belongsTo(TaskReport) : گزارشِ والد (replyTo).
 *  - hasMany(TaskReport)   : پاسخ‌ها.
 *  - تریت‌ها: ضمیمه، منشن.
 */
class TaskReport extends Model
{
    use HasAttachments;
    use HasMentions;

    protected $guarded = [];

    /** وظیفهٔ مرتبط. */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /** نویسندهٔ گزارش. */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** گزارشی که این گزارش پاسخِ آن است. */
    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(TaskReport::class, 'reply_to_report_id');
    }

    /** پاسخ‌های این گزارش. */
    public function replies(): HasMany
    {
        return $this->hasMany(TaskReport::class, 'reply_to_report_id');
    }
}
