<?php

namespace App\Filament\Widgets;

use App\Models\Central\SignupRequest;
use App\Models\Central\Subscription;
use App\Models\Central\SupportTicket;
use App\Models\Central\Tenant;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;

/**
 * فهرستِ هشدارهای پلتفرم — رویدادهایی که نیاز به اقدامِ اپراتور دارند.
 */
class PlatformAlertsTable extends Widget
{
    protected string $view = 'filament.widgets.platform-alerts-table';

    protected int|string|array $columnSpan = 'full';

    public function getAlerts(): Collection
    {
        $alerts = collect();

        // تیکت‌های اولویتِ بالا
        SupportTicket::whereIn('status', ['open', 'pending'])
            ->where('priority', 'high')
            ->latest()
            ->limit(5)
            ->get()
            ->each(function (SupportTicket $t) use ($alerts): void {
                $alerts->push([
                    'severity' => 'danger',
                    'title' => "تیکتِ اولویتِ بالا: «{$t->subject}»",
                    'description' => 'مستأجر: ' . ($t->tenant?->name ?? '—'),
                    'url' => route('filament.landlord.resources.support-tickets.edit', ['record' => $t->id]),
                ]);
            });

        // اشتراک‌هایی که تا ۷ روزِ دیگر منقضی می‌شوند
        Subscription::with('tenant', 'plan')
            ->where('status', 'active')
            ->whereBetween('expires_at', [now()->toDateString(), now()->addDays(7)->toDateString()])
            ->limit(5)
            ->get()
            ->each(function (Subscription $s) use ($alerts): void {
                $days = (int) now()->diffInDays($s->expires_at);
                $alerts->push([
                    'severity' => 'warning',
                    'title' => "اشتراکِ «{$s->tenant?->name}» تا {$days} روز دیگر منقضی می‌شود",
                    'description' => 'پلن: ' . ($s->plan?->name ?? '—'),
                    'url' => route('filament.landlord.resources.subscriptions.edit', ['record' => $s->id]),
                ]);
            });

        // مستأجرهایی که به سقفِ کاربر نزدیکند (>80%)
        Tenant::with('plan')
            ->where('status', 'active')
            ->whereNotNull('plan_id')
            ->get()
            ->filter(function (Tenant $t): bool {
                $limit = (int) ($t->plan?->user_limit ?? 0);
                return $limit > 0 && $t->user_count >= ($limit * 0.8);
            })
            ->take(5)
            ->each(function (Tenant $t) use ($alerts): void {
                $alerts->push([
                    'severity' => 'warning',
                    'title' => "«{$t->name}» به سقفِ کاربرِ پلن نزدیک است",
                    'description' => "{$t->user_count} از {$t->plan?->user_limit} کاربر — ارتقای پلن پیشنهاد می‌شود",
                    'url' => route('filament.landlord.resources.tenants.edit', ['record' => $t->id]),
                ]);
            });

        // درخواست‌های ثبت‌نام در انتظار
        $pending = SignupRequest::where('status', 'pending')->count();
        if ($pending > 0) {
            $alerts->push([
                'severity' => 'info',
                'title' => "{$pending} درخواستِ ثبت‌نام در انتظار",
                'description' => 'برای تأمینِ میزکار بررسی کنید',
                'url' => route('filament.landlord.resources.signup-requests.index'),
            ]);
        }

        return $alerts;
    }
}
