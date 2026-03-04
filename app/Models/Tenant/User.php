<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

/**
 * مدل «کاربر» — جدولِ users در پایگاه‌دادهٔ مستأجر.
 *
 * کارمندِ این میزکار. کاربران سراسری نیستند؛ هر کاربر تنها به یک میزکار
 * تعلق دارد. نقشِ درشت (owner/admin/member/guest) روی ستونِ role است و
 * موجودیتِ جداگانهٔ Membership وجود ندارد.
 *
 * این مدل JWTSubject را پیاده می‌کند تا guardِ `api` بتواند برایش
 * توکنِ JSON Web Token صادر کند.
 *
 * روابط:
 *  - belongsTo(OrganizationalPosition) : سمتِ سازمانی.
 *  - hasMany(ProjectMember) / belongsToMany(Project) : عضویتِ پروژه‌ها.
 *  - hasMany(ConversationMember) / belongsToMany(Conversation) : عضویتِ گفتگوها.
 *  - hasMany(TaskAssignee) / belongsToMany(Task) : وظایفِ تخصیص‌یافته.
 *  - hasMany(Task) به‌عنوان سازنده، hasMany(Project) به‌عنوان سازنده.
 *  - hasMany(Note) : یادداشت‌های خصوصی.
 */
class User extends Authenticatable implements JWTSubject
{
    use Notifiable;

    protected $guarded = [];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
    ];

    /** شناسه‌ای که در claimِ `sub` توکن قرار می‌گیرد. */
    public function getJWTIdentifier(): mixed
    {
        return $this->getKey();
    }

    /**
     * claimهای سفارشیِ توکن.
     *
     * شناسهٔ مستأجر (`tid`) درون توکن قرار می‌گیرد تا یک توکن فقط روی
     * همان مستأجرِ صادرکننده معتبر باشد (جلوگیری از سوءاستفادهٔ میان‌مستأجری).
     *
     * @return array<string, mixed>
     */
    public function getJWTCustomClaims(): array
    {
        return [
            'tid' => tenant('id'),
        ];
    }

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'email_verified_at' => 'datetime',
            'birthday' => 'date',
            'two_factor_enabled' => 'boolean',
            'activity_hidden' => 'boolean',
            'background_shuffle' => 'boolean',
            'last_seen_at' => 'datetime',
            'removed_at' => 'datetime',
        ];
    }

    /** سمتِ سازمانیِ کاربر. */
    public function organizationalPosition(): BelongsTo
    {
        return $this->belongsTo(OrganizationalPosition::class);
    }

    /** ردیف‌های عضویتِ پروژه. */
    public function projectMemberships(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    /** پروژه‌هایی که کاربر عضوِ آن‌هاست. */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_members')
            ->withPivot(['role', 'gantt_readonly', 'monitoring_only', 'last_visited_at'])
            ->withTimestamps();
    }

    /** پروژه‌هایی که کاربر ساخته است. */
    public function createdProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'creator_id');
    }

    /** گفتگوهایی که کاربر عضوِ آن‌هاست. */
    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class, 'conversation_members')
            ->withPivot(['role', 'notifications_enabled', 'last_read_message_id'])
            ->withTimestamps();
    }

    /** ردیف‌های تخصیصِ وظیفه (انجام‌دهنده/تأییدکننده). */
    public function taskAssignments(): HasMany
    {
        return $this->hasMany(TaskAssignee::class);
    }

    /** وظایفِ تخصیص‌یافته به کاربر. */
    public function assignedTasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_assignees')
            ->withPivot(['role', 'completed_at'])
            ->withTimestamps();
    }

    /** وظایفی که کاربر ساخته است. */
    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'creator_id');
    }

    /** پیام‌های ارسالیِ کاربر. */
    public function sentMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /** یادداشت‌های خصوصیِ کاربر. */
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'owner_id');
    }

    /** پرونده‌های مشتری که کاربر عضوِ آن‌هاست. */
    public function customerFiles(): BelongsToMany
    {
        return $this->belongsToMany(CustomerFile::class, 'customer_file_members')
            ->withPivot('role')->withTimestamps();
    }

    /** مجوزهای ریزدانهٔ اعطاشده به کاربر. */
    public function permissionGrants(): HasMany
    {
        return $this->hasMany(PermissionGrant::class);
    }

    /** بررسیِ دارابودنِ یک مجوزِ ریز. */
    public function hasPermission(string $key): bool
    {
        return $this->permissionGrants()->where('permission_key', $key)->exists();
    }

    /** سابقهٔ ورودِ کاربر. */
    public function loginAudits(): HasMany
    {
        return $this->hasMany(LoginAudit::class);
    }

    /** پین‌های کاربر. */
    public function pins(): HasMany
    {
        return $this->hasMany(Pin::class);
    }

    /** نشان‌شده‌های کاربر. */
    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }
}
