<?php

namespace App\Providers;

use App\Models\Tenant\Task;
use App\Models\Tenant\User;
use App\Observers\TaskObserver;
use App\Observers\UserObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // با هر تغییرِ وظیفه، درصدِ پیشرفتِ پروژهٔ مرتبط بازمحاسبه می‌شود (§۳.۷).
        Task::observe(TaskObserver::class);

        // نگه‌داریِ شمارندهٔ `tenants.user_count` برای enforcement سقفِ پلن.
        User::observe(UserObserver::class);

        // ضدِ Mixed-Content: URL دیسکِ public را با scheme/host درخواستِ جاری همگام کن.
        // بدون این، APP_URL ثابت (http://project.test) برای زیردامنه‌های https خطا می‌دهد.
        if (! $this->app->runningInConsole() && request()->server('HTTP_HOST') !== null) {
            $scheme = request()->getScheme();
            $host = request()->getHttpHost();
            config([
                'filesystems.disks.public.url' => $scheme . '://' . $host . '/storage',
            ]);
            URL::forceScheme($scheme);
        }
    }
}
