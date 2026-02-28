<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * مدل «گروه پروژه» — جدولِ project_group_categories در پایگاه‌دادهٔ مستأجر.
 *
 * روابط:
 *  - belongsTo(User)             : سازندهٔ گروه.
 *  - belongsToMany(Project)      : پروژه‌های درونِ این گروه (یک پروژه می‌تواند
 *                                  در چند گروه باشد) از طریقِ project_group_assignments.
 */
class ProjectGroupCategory extends Model
{
    protected $guarded = [];

    /** سازندهٔ گروه. */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    /** پروژه‌های درونِ این گروه. */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(
            Project::class,
            'project_group_assignments',
            'project_group_category_id',
            'project_id'
        )->withTimestamps();
    }
}
