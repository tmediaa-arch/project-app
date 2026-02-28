<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Models\Concerns\Bookmarkable;
use App\Models\Concerns\HasActivityLogs;
use App\Models\Concerns\HasAttachments;
use App\Models\Concerns\HasLabels;
use App\Models\Concerns\HasMentions;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * مدل «وظیفه» — جدولِ tasks در پایگاه‌دادهٔ مستأجر.
 *
 * واحدِ جهان‌شمولِ کار؛ هر وظیفه دقیقاً به یک پروژه تعلق دارد.
 *
 * روابط:
 *  - belongsTo(Project)              : پروژهٔ مالک.
 *  - belongsTo(User)                 : سازنده.
 *  - belongsTo(BoardColumn)          : ستونِ بُردِ جاری.
 *  - belongsTo(Phase)                : فازِ گانت.
 *  - belongsTo(Task)                 : الگوی مبدأ (sourceTemplate).
 *  - hasMany(TaskAssignee) / belongsToMany(User) : انجام‌دهندگان/تأییدکنندگان.
 *  - hasMany(ChecklistItem)          : ردیف‌های چک‌لیست.
 *  - hasOne(RecurrenceRule)          : قاعدهٔ تکرار.
 *  - hasMany(TaskReport)             : گزارش‌های پیشرفت.
 *  - hasMany(TaskVisit)              : ردیابیِ بازدید.
 *  - belongsToMany(Task)             : پیش‌نیازها و وابسته‌ها (گرافِ وابستگی).
 *  - تریت‌ها: برچسب، ضمیمه، لاگ فعالیت، منشن، نشان‌پذیری.
 */
class Task extends Model
{
    use SoftDeletes;
    use HasLabels;
    use HasAttachments;
    use HasActivityLogs;
    use HasMentions;
    use Bookmarkable;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'progress_percent' => 'integer',
            'weight' => 'decimal:2',
            'reminder_at' => 'datetime',
            'due_at' => 'datetime',
            'starts_at' => 'datetime',
            'completed_at' => 'datetime',
            'is_template' => 'boolean',
            'is_shared' => 'boolean',
        ];
    }

    /** پروژهٔ مالک. */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /** سازندهٔ وظیفه. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /** ستونِ بُردِ جاری. */
    public function boardColumn(): BelongsTo
    {
        return $this->belongsTo(BoardColumn::class);
    }

    /** فازِ گانت. */
    public function phase(): BelongsTo
    {
        return $this->belongsTo(Phase::class);
    }

    /** الگوی مبدأ در صورتِ ساخت از روی الگو. */
    public function sourceTemplate(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'source_template_id');
    }

    /** ردیف‌های تخصیص. */
    public function taskAssignees(): HasMany
    {
        return $this->hasMany(TaskAssignee::class);
    }

    /** کاربرانِ تخصیص‌یافته. */
    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'task_assignees')
            ->withPivot(['role', 'completed_at'])
            ->withTimestamps();
    }

    /** ردیف‌های چک‌لیست. */
    public function checklistItems(): HasMany
    {
        return $this->hasMany(ChecklistItem::class)->orderBy('position');
    }

    /** قاعدهٔ تکرار. */
    public function recurrenceRule(): HasOne
    {
        return $this->hasOne(RecurrenceRule::class);
    }

    /** گزارش‌های پیشرفت. */
    public function reports(): HasMany
    {
        return $this->hasMany(TaskReport::class);
    }

    /** بازدیدهای ثبت‌شده. */
    public function visits(): HasMany
    {
        return $this->hasMany(TaskVisit::class);
    }

    /** وظایفِ پیش‌نیازِ این وظیفه. */
    public function prerequisites(): BelongsToMany
    {
        return $this->belongsToMany(
            Task::class,
            'task_dependencies',
            'dependent_task_id',
            'predecessor_task_id'
        )->withPivot('is_valid')->withTimestamps();
    }

    /** وظایفی که به این وظیفه وابسته‌اند. */
    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(
            Task::class,
            'task_dependencies',
            'predecessor_task_id',
            'dependent_task_id'
        )->withPivot('is_valid')->withTimestamps();
    }
}
