<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Models\Central\Invoice;
use App\Models\Central\Payment;
use App\Models\Central\Plan;
use App\Models\Central\Subscription;
use App\Models\Central\Tenant;
use App\Services\PlanFeatureService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * @group ۲۰) صورت‌حسابِ میزکار
 *
 * نمایِ مالکِ میزکار از اشتراکِ فعال، فاکتورها و پرداخت‌ها. داده‌ها از
 * پایگاه‌دادهٔ مرکزی (landlord) خوانده می‌شوند و فقط محدود به همان مستأجر هستند.
 *
 * @authenticated
 */
class BillingController extends ApiController
{
    public function __construct(private readonly PlanFeatureService $plans) {}

    /**
     * خلاصهٔ صورت‌حساب
     *
     * شاملِ پلنِ فعال، اشتراکِ جاری، مصرف فعلی و فهرستِ پلن‌های قابلِ ارتقا.
     *
     * @response 200 {"success":true,"message":"خلاصهٔ صورت‌حساب.","data":{"plan":{"id":1,"name":"پایه"},"subscription":{"id":1,"status":"active","expires_at":"2026-12-31"},"usage":{"user_count":4,"user_limit":5,"storage_used_bytes":1234567,"storage_quota_bytes":5368709120},"available_plans":[]}}
     */
    public function summary(): JsonResponse
    {
        $this->authorizeOwner();

        $tenant = $this->tenant();
        $tenant?->load(['plan', 'activeSubscription.plan']);

        $plan = $tenant?->plan;
        $sub = $tenant?->activeSubscription;
        $current = $sub?->plan ?? $plan;

        $available = Plan::query()
            ->where('is_active', true)
            ->where('is_public', true)
            ->when($current, fn ($q) => $q->where('tier', '>=', (int) $current->tier))
            ->orderBy('tier')
            ->get(['id', 'name', 'slug', 'tier', 'price', 'currency', 'billing_cycle', 'user_limit', 'storage_quota_bytes', 'feature_flags']);

        return $this->ok('خلاصهٔ صورت‌حساب.', [
            'plan' => $plan ? [
                'id' => $plan->id,
                'name' => $plan->name,
                'slug' => $plan->slug,
                'tier' => (int) $plan->tier,
                'price' => (float) $plan->price,
                'currency' => $plan->currency,
                'billing_cycle' => $plan->billing_cycle,
                'feature_flags' => $plan->feature_flags ?? [],
            ] : null,
            'subscription' => $sub ? [
                'id' => $sub->id,
                'license_key' => $sub->license_key,
                'status' => $sub->status,
                'starts_at' => $sub->starts_at?->toIso8601String(),
                'expires_at' => $sub->expires_at?->toIso8601String(),
                'cancelled_at' => $sub->cancelled_at?->toIso8601String(),
            ] : null,
            'usage' => [
                'user_count' => $this->plans->currentUserCount(),
                'user_limit' => $this->plans->userLimit(),
                'storage_used_bytes' => $this->plans->currentStorageBytes(),
                'storage_quota_bytes' => $this->plans->storageQuotaBytes(),
            ],
            'available_plans' => $available->map(fn (Plan $p) => [
                'id' => $p->id,
                'name' => $p->name,
                'slug' => $p->slug,
                'tier' => (int) $p->tier,
                'price' => (float) $p->price,
                'currency' => $p->currency,
                'billing_cycle' => $p->billing_cycle,
                'user_limit' => (int) $p->user_limit,
                'storage_quota_bytes' => (int) $p->storage_quota_bytes,
                'feature_flags' => $p->feature_flags ?? [],
                'is_current' => $current && $p->id === $current->id,
            ]),
        ]);
    }

    /**
     * فهرستِ فاکتورها
     *
     * @queryParam status string فیلتر براساس وضعیت. Example: paid
     *
     * @response 200 {"success":true,"message":"فاکتورها.","data":[{"id":1,"number":"INV-001","amount":2400000,"status":"paid"}]}
     */
    public function invoices(Request $request): JsonResponse
    {
        $this->authorizeOwner();

        $rows = Invoice::query()
            ->where('tenant_id', tenant('id'))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest('issued_at')
            ->paginate(20);

        $data = $rows->getCollection()->map(fn (Invoice $i): array => [
            'id' => $i->id,
            'number' => $i->number,
            'amount' => (float) $i->amount,
            'currency' => $i->currency,
            'status' => $i->status,
            'issued_at' => $i->issued_at?->toIso8601String(),
            'due_at' => $i->due_at?->toIso8601String(),
            'paid_at' => $i->paid_at?->toIso8601String(),
        ]);

        return $this->paginated('فاکتورها.', $rows, $data);
    }

    /**
     * فهرستِ پرداخت‌ها
     *
     * @response 200 {"success":true,"message":"پرداخت‌ها.","data":[{"id":1,"amount":2400000,"method":"gateway"}]}
     */
    public function payments(): JsonResponse
    {
        $this->authorizeOwner();

        $rows = Payment::query()
            ->whereHas('invoice', fn ($q) => $q->where('tenant_id', tenant('id')))
            ->latest('paid_at')
            ->paginate(20);

        $data = $rows->getCollection()->map(fn (Payment $p): array => [
            'id' => $p->id,
            'invoice_id' => $p->invoice_id,
            'amount' => (float) $p->amount,
            'method' => $p->method,
            'reference' => $p->reference,
            'paid_at' => $p->paid_at?->toIso8601String(),
        ]);

        return $this->paginated('پرداخت‌ها.', $rows, $data);
    }

    /**
     * درخواستِ ارتقای پلن
     *
     * مالکِ میزکار درخواستِ ارتقا را ثبت می‌کند. مدیر سامانه پس از صدورِ فاکتور
     * و تأییدِ پرداخت، اشتراکِ جدید را در پنل خود فعال می‌کند.
     *
     * @bodyParam plan_slug string required شناسهٔ پلنِ هدف. Example: pro
     *
     * @response 200 {"success":true,"message":"درخواستِ ارتقا ثبت شد. فاکتور تا دقایقی دیگر برای شما صادر می‌شود."}
     * @response 422 scenario="downgrade" {"success":false,"message":"تنزل پلن مجاز نیست."}
     */
    public function requestUpgrade(Request $request): JsonResponse
    {
        $this->authorizeOwner();

        $data = $request->validate(['plan_slug' => ['required', 'string']]);
        $target = Plan::where('slug', $data['plan_slug'])
            ->where('is_active', true)
            ->firstOrFail();

        $tenant = $this->tenant();
        $current = $tenant?->plan;
        if ($current && (int) $target->tier < (int) $current->tier) {
            return $this->fail('تنزلِ پلن مجاز نیست.', 422);
        }

        // یک اشتراک پیش‌نویس + فاکتور صادرشده می‌سازیم.
        $subscription = Subscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $target->id,
            'license_key' => 'lic_' . bin2hex(random_bytes(16)),
            'status' => 'pending',
            'starts_at' => now()->toDateString(),
            'expires_at' => $target->billing_cycle === 'yearly'
                ? now()->addYear()->toDateString()
                : now()->addMonth()->toDateString(),
        ]);

        Invoice::create([
            'tenant_id' => $tenant->id,
            'subscription_id' => $subscription->id,
            'number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)),
            'amount' => $target->price,
            'currency' => $target->currency,
            'status' => 'issued',
            'issued_at' => now()->toDateString(),
            'due_at' => now()->addDays(7)->toDateString(),
        ]);

        return $this->ok('درخواستِ ارتقا ثبت شد. فاکتور صادر شد و پس از پرداخت، پلنِ شما فعال می‌شود.', [
            'subscription_id' => $subscription->id,
        ]);
    }

    /** اطمینان از این‌که فقط مالکِ میزکار به این بخش دسترسی دارد. */
    private function authorizeOwner(): void
    {
        abort_unless(auth('api')->user()?->role === 'owner', 403, 'تنها مالکِ میزکار به صورت‌حساب دسترسی دارد.');
    }

    /** مستأجرِ جاری (از زمینهٔ Stancl). */
    private function tenant(): ?Tenant
    {
        $current = tenant();

        return $current instanceof Tenant ? $current : null;
    }
}
