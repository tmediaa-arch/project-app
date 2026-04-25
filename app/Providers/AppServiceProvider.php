<?php

namespace App\Providers;

use App\Models\Tenant\Task;
use App\Observers\TaskObserver;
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
    }
}
