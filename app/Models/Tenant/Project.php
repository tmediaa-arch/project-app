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
 * مدل «پروژه» — جدولِ projects در پایگاه‌دادهٔ مستأجر.
 *
 * ظرفِ وظایف و واحدِ همکاری. پروژه‌ها هرگز حذف نمی‌شوند، فقط آرشیو.
 *
 * روابط:
 *  - belongsTo(User)              : سازنده و آرشیوکننده.
 *  - hasMany(ProjectMember) / belongsToMany(User) : اعضای پروژه.
 *  - belongsToMany(ProjectGroupCategory) : گروه‌بندیِ پروژه.
 *  - hasMany(Task)                : وظایفِ پروژه.
 *  - hasMany(Phase)               : فازهای گانت.
 *  - hasOne(Board)                : بُردِ کانبان.
 *  - hasOne(GanttChart)           : گانت‌چارت.
 *  - hasOne(Conversation)         : گروهِ گفتگوی پروژه.
 *  - تریت‌ها: برچسب، ضمیمه، لاگ فعالیت، پین‌پذیری.
 */
class Project extends Model
{
    use SoftDeletes;
    use HasLabels;
    use HasAttachments;
    use HasActivityLogs;
    use Pinnable;

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'advanced_settings' => 'array',
            'progress_percent' => 'decimal:2',
            'archived_at' => 'datetime',
        ];
    }

    /** سازندهٔ پروژه. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /** آرشیوکنندهٔ پروژه. */
    public function archivedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'archived_by_user_id');
    }

    /** ردیف‌های عضویتِ پروژه. */
    public function projectMembers(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    /** کاربرانِ عضوِ پروژه. */
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_members')
            ->withPivot(['role', 'gantt_readonly', 'monitoring_only', 'last_visited_at'])
            ->withTimestamps();
    }

    /** گروه‌هایی که پروژه در آن‌هاست. */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(
            ProjectGroupCategory::class,
            'project_group_assignments',
            'project_id',
            'project_group_category_id'
        )->withTimestamps();
    }

    /** وظایفِ پروژه. */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /** فازهای گانت. */
    public function phases(): HasMany
    {
        return $this->hasMany(Phase::class);
    }

    /** بُردِ کانبانِ پروژه. */
    public function board(): HasOne
    {
        return $this->hasOne(Board::class);
    }

    /** گانت‌چارتِ پروژه. */
    public function ganttChart(): HasOne
    {
        return $this->hasOne(GanttChart::class);
    }

    /** گروهِ گفتگوی پروژه. */
    public function conversation(): HasOne
    {
        return $this->hasOne(Conversation::class)->where('type', 'project_group');
    }
}
