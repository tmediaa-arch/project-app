<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use App\Filament\Widgets\PlanDistributionChart;
use App\Filament\Widgets\PlatformAlertsTable;
use App\Filament\Widgets\PlatformStatsOverview;
use App\Filament\Widgets\RevenueTrendChart;
use App\Http\Middleware\SetLandlordLocale;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

/**
 * پنلِ «landlord» (مدیر سامانه).
 *
 * این پنل روی پایگاه‌دادهٔ مرکزی کار می‌کند و با guardِ مجزای
 * `system_admin` احراز هویت می‌شود. اپراتورهای SaaS از این پنل،
 * مستأجرها، دامنه‌ها، پلن‌ها و اشتراک‌ها را مدیریت می‌کنند.
 */
class LandlordPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        // پنلِ landlord فقط روی دامنه‌های مرکزی فعال است. روی زیردامنه‌های
        // مستأجر، مسیرهای /landlord/* اصلاً ثبت نمی‌شوند و React-SPA با
        // مسیرِ catch-all در routes/tenant.php سرو می‌شود.
        $centralDomains = array_values(array_filter(
            (array) config('tenancy.central_domains', []),
        ));

        return $panel
            ->default()
            ->id('landlord')
            ->path('landlord')
            ->domains($centralDomains)
            ->brandName('پروژه‌اپ — مدیر سامانه')
            ->login()
            // احراز هویت با guardِ اپراتورهای پلتفرم (مدل SystemAdmin، پایگاه‌دادهٔ مرکزی).
            ->authGuard('system_admin')
            ->colors([
                'primary' => Color::Indigo,
            ])
            ->font('Vazirmatn')
            ->viteTheme('resources/css/filament/landlord/theme.css')
            // گروه‌بندیِ منوی ناوبریِ پنل.
            ->navigationGroups([
                'مستأجرها و دامنه',
                'اشتراک و پلن',
                'مالی و پشتیبانی',
                'سامانه',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
                PlatformStatsOverview::class,
                RevenueTrendChart::class,
                PlanDistributionChart::class,
                PlatformAlertsTable::class,
            ])
            ->sidebarCollapsibleOnDesktop()
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                SetLandlordLocale::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
