<?php

namespace App\Filament\Widgets;

use App\Models\Central\Invoice;
use App\Models\Central\Subscription;
use App\Models\Central\SupportTicket;
use App\Models\Central\Tenant;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * ویجتِ آمارِ کلانِ پلتفرم — F-SA-9.
 *
 * چهار KPI اصلی: مشتریانِ فعال، کاربرانِ کل، میزکارهای معلق، درآمدِ ماه.
 */
class PlatformStatsOverview extends BaseWidget
{
    protected ?string $heading = 'نمای کلانِ پلتفرم';

    protected function getStats(): array
    {
        $activeTenants = Tenant::where('status', 'active')->count();
        $newThisMonth = Tenant::where('status', 'active')
            ->where('created_at', '>=', now()->startOfMonth())->count();
        $totalUsers = (int) Tenant::sum('user_count');
        $usersThisMonth = (int) Tenant::where('last_activity_at', '>=', now()->subDays(30))->sum('user_count');
        $suspended = Tenant::whereIn('status', ['suspended', 'deactivated'])->count();
        $monthlyRevenue = (float) Invoice::where('status', 'paid')
            ->whereDate('paid_at', '>=', now()->startOfMonth())
            ->sum('amount');
        $monthlyRevenueLastMonth = (float) Invoice::where('status', 'paid')
            ->whereBetween('paid_at', [now()->subMonth()->startOfMonth(), now()->startOfMonth()])
            ->sum('amount');
        $revenueDelta = $monthlyRevenueLastMonth > 0
            ? (int) round((($monthlyRevenue - $monthlyRevenueLastMonth) / $monthlyRevenueLastMonth) * 100)
            : null;
        $openTickets = SupportTicket::whereIn('status', ['open', 'pending'])->count();

        return [
            Stat::make('مشتریانِ فعال', $activeTenants)
                ->description("$newThisMonth جدید در این ماه")
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('کاربرانِ کل', number_format($totalUsers))
                ->description("$usersThisMonth کاربرِ فعال در ۳۰ روز")
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),
            Stat::make('میزکارهای معلق / غیرفعال', $suspended)
                ->description($suspended > 0 ? 'نیازمندِ پیگیری' : 'وضعیت سالم')
                ->descriptionIcon($suspended > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-check-circle')
                ->color($suspended > 0 ? 'warning' : 'success'),
            Stat::make('درآمدِ ماهِ جاری', number_format($monthlyRevenue / 10) . ' ت')
                ->description($revenueDelta !== null
                    ? ($revenueDelta >= 0 ? "+{$revenueDelta}% نسبت به ماهِ قبل" : "{$revenueDelta}% نسبت به ماهِ قبل")
                    : 'دادهٔ مقایسه‌ای کافی نیست')
                ->descriptionIcon($revenueDelta !== null && $revenueDelta >= 0
                    ? 'heroicon-m-arrow-trending-up'
                    : 'heroicon-m-arrow-trending-down')
                ->color($revenueDelta !== null && $revenueDelta < 0 ? 'warning' : 'success'),
        ];
    }

    protected function getColumns(): int
    {
        return 4;
    }
}
