<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Central\Plan;
use App\Models\Central\PlanChange;
use App\Models\Central\SignupRequest;
use App\Models\Central\Subscription;
use App\Models\Central\Tenant;
use App\Models\Tenant\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * سرویسِ provisioning مستأجر — هستهٔ فلوی F-SA-2.
 *
 * یک مستأجر تازه می‌سازد، پایگاه‌دادهٔ مستأجر را مهاجرت می‌دهد، اکانتِ
 * مالک را داخلِ پایگاه‌دادهٔ مستأجر ایجاد می‌کند و اشتراکِ پلنِ اولیه را
 * در پایگاه‌دادهٔ مرکزی ثبت می‌کند.
 */
class TenantProvisioner
{
    public function __construct(private readonly KavenegarSmsService $sms) {}

    /**
     * یک مستأجر تازه براساسِ یک SignupRequest می‌سازد.
     *
     * @param  SignupRequest  $request   درخواستِ تأییدشده
     * @param  Plan  $plan               پلنِ اولیه (معمولاً «پایه»)
     * @param  ?int  $systemAdminId      شناسهٔ اپراتورِ اعمال‌کننده (برای ممیزی)
     * @return Tenant                    مستأجرِ ساخته‌شده
     */
    public function provisionFromSignup(SignupRequest $request, Plan $plan, ?int $systemAdminId = null): Tenant
    {
        // توجه: Stancl هنگامِ ساختِ Tenant، CREATE DATABASE/CONNECTION اجرا می‌کند
        // که داخلِ یک تراکنشِ MySQL باز کار نمی‌کند (auto-commit DDL → «There is
        // no active transaction»). به همین دلیل کلِ این فلو خارج از تراکنش است.

        $slug = $this->uniqueSlug($request->workspace_name);
        $centralConn = (string) config('tenancy.database.central_connection');

        // ۱) ساختِ مستأجر و provisioning پایگاه‌دادهٔ آن (با eventهای Stancl).
        $tenant = Tenant::create([
            'id' => (string) Str::uuid(),
            'name' => $request->workspace_name,
            'slug' => $slug,
            'database_name' => 'tenant_' . str_replace('-', '_', $slug),
            'plan_id' => $plan->id,
            'status' => 'active',
        ]);

        // ۲) ساختِ زیردامنه — `{slug}.{central_domain}`.
        $centralDomain = (string) config('tenancy.central_domains.0', 'project.test');
        $tenant->domains()->create(['domain' => $slug . '.' . $centralDomain]);

        // ۳) ساختِ اشتراکِ پلنِ اولیه.
        $licenseKey = 'LIC-' . strtoupper(bin2hex(random_bytes(10)));
        Subscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'license_key' => $licenseKey,
            'status' => 'active',
            'starts_at' => now()->toDateString(),
            'expires_at' => $plan->billing_cycle === 'yearly'
                ? now()->addYear()->toDateString()
                : now()->addMonth()->toDateString(),
        ]);

        // ۴) ممیزیِ تخصیصِ پلنِ اولیه.
        PlanChange::create([
            'tenant_id' => $tenant->id,
            'from_plan_id' => null,
            'to_plan_id' => $plan->id,
            'change_type' => 'initial',
            'system_admin_id' => $systemAdminId,
            'note' => 'تخصیصِ اولیه از طریقِ فلوی provisioning خودکار.',
            'changed_at' => now(),
        ]);

        // ۵) ساختِ اکانتِ مالک داخلِ پایگاه‌دادهٔ مستأجر.
        $tenant->run(function () use ($request, $tenant, $centralConn): void {
            $owner = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'mobile' => $request->mobile,
                'password' => $request->password_hash, // از پیش هش‌شده — مستقیماً درج می‌شود
                'role' => 'owner',
                'status' => 'active',
            ]);

            // مستأجر را در پنلِ مرکزی به‌عنوان «دارای مالک» علامت‌گذاری می‌کنیم.
            Tenant::on($centralConn)->where('id', $tenant->id)
                ->update(['user_count' => 1, 'last_activity_at' => now()]);

            // ثبتِ عضویتِ کاربر در میزکار — برای چند-میزکاری (آیتم #1)
            try {
                \App\Models\Central\UserWorkspaceMembership::create([
                    'mobile' => $request->mobile,
                    'tenant_id' => $tenant->id,
                    'user_id' => $owner->id,
                    'role' => 'owner',
                    'display_name' => $request->workspace_name,
                    'last_accessed_at' => now(),
                ]);
            } catch (\Throwable $e) {
                Log::warning('Failed to record user_workspace_membership', ['error' => $e->getMessage()]);
            }

            // یادداشت: تعریفِ یک workspace_profile ابتدایی.
            if (class_exists(\App\Models\Tenant\WorkspaceProfile::class)
                && \App\Models\Tenant\WorkspaceProfile::count() === 0) {
                \App\Models\Tenant\WorkspaceProfile::create([
                    'display_name' => $request->workspace_name,
                    'owner_user_id' => $owner->id,
                ]);
            }
        });

        // ۶) ثبتِ تغییرِ وضعیتِ درخواست.
        $request->update([
            'status' => 'provisioned',
            'processed_by_admin_id' => $systemAdminId,
            'processed_at' => now(),
        ]);

        // ۷) ارسالِ اعتبارنامه (پیامک).
        $this->notifyOwner($request, $tenant);

        return $tenant;
    }

    /** ارسالِ پیامِ خوش‌آمد و لینکِ ورود به مالکِ تازه. */
    private function notifyOwner(SignupRequest $request, Tenant $tenant): void
    {
        $loginUrl = 'https://' . $tenant->domains()->first()?->domain;
        try {
            $this->sms->send(
                $request->mobile,
                "مدیریت پروژه تدبیر — میزکارِ «{$tenant->name}» شما ساخته شد. ورود: {$loginUrl}",
            );
        } catch (\Throwable $e) {
            Log::warning('Failed to notify provisioned owner', [
                'tenant_id' => $tenant->id,
                'mobile' => $request->mobile,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /** تولیدِ یک slug یکتا برای زیردامنه و نامِ پایگاه‌داده. */
    private function uniqueSlug(string $workspaceName): string
    {
        $base = Str::slug($workspaceName) ?: 'workspace';
        $slug = $base;
        $counter = 1;
        while (Tenant::where('slug', $slug)->exists()) {
            $slug = $base . '-' . (++$counter);
        }

        return $slug;
    }
}
