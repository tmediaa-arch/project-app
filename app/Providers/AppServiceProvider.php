<?php

namespace App\Providers;

use App\Models\Tenant\Task;
use App\Models\Tenant\User;
use App\Observers\TaskObserver;
use App\Observers\UserObserver;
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
    }
}
