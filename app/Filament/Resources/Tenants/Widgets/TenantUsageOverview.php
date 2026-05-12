<?php

namespace App\Filament\Resources\Tenants\Widgets;

use App\Models\Central\Tenant;
use Filament\Widgets\Concerns\InteractsWithPageTable;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

/**
 * ویجتِ مصرفِ یک مستأجر — کاربر، ذخیره‌سازی، پلن.
 *
 * در صفحهٔ EditTenant نمایش داده می‌شود و وضعیتِ سهمیه و درصد مصرف را
 * نسبت به سقفِ پلن نشان می‌دهد.
 */
class TenantUsageOverview extends BaseWidget
{
    public ?Tenant $record = null;

    protected function getStats(): array
    {
        if (! $this->record) {
            return [];
        }

        $tenant = $this->record->loadMissing('plan');
        $plan = $tenant->plan;
        $userLimit = (int) ($plan?->user_limit ?? 0);
        $storageLimit = (int) ($plan?->storage_quota_bytes ?? 0);
        $usedStorage = (int) $tenant->storage_used_bytes;

        $userPct = $userLimit > 0 ? min(100, (int) round(($tenant->user_count / $userLimit) * 100)) : 0;
        $storagePct = $storageLimit > 0 ? min(100, (int) round(($usedStorage / $storageLimit) * 100)) : 0;

        return [
            Stat::make('پلنِ فعال', $plan?->name ?? 'بدون پلن')
                ->description($plan ? "tier {$plan->tier} · " . ($plan->billing_cycle === 'yearly' ? 'سالانه' : 'ماهانه') : 'تخصیص نیافته')
                ->color($plan ? 'success' : 'warning'),
            Stat::make('کاربران', "{$tenant->user_count} / " . ($userLimit ?: '—'))
                ->description("{$userPct}% از سقف")
                ->descriptionIcon($userPct >= 80 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-users')
                ->color($userPct >= 100 ? 'danger' : ($userPct >= 80 ? 'warning' : 'info'))
                ->chart($this->fakeChartFor($userPct)),
            Stat::make('ذخیره‌سازی', number_format($usedStorage / 1048576, 1) . ' MB از '
                . ($storageLimit > 0 ? number_format($storageLimit / 1073741824, 1) . ' GB' : '—'))
                ->description("{$storagePct}% از سهمیه")
                ->descriptionIcon($storagePct >= 80 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-cloud-arrow-up')
                ->color($storagePct >= 100 ? 'danger' : ($storagePct >= 80 ? 'warning' : 'info'))
                ->chart($this->fakeChartFor($storagePct)),
            Stat::make('آخرین فعالیت', $tenant->last_activity_at?->diffForHumans() ?? '—')
                ->description($tenant->last_activity_at?->format('Y-m-d H:i') ?? 'ثبت نشده')
                ->color('gray'),
        ];
    }

    private function fakeChartFor(int $pct): array
    {
        // یک نمودارِ ساده برای جلوهٔ بصری — می‌توان بعداً با سری زمانیِ واقعی جایگزین کرد.
        $base = max(0, $pct - 10);
        return [$base, $base + 2, $base + 4, $base + 6, $base + 8, $pct];
    }

    protected function getColumns(): int
    {
        return 4;
    }
}
