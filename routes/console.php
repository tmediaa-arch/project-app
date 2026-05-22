<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// زمان‌بندیِ روزانه — یادآوری روز تولد + انقضای اشتراک + پردازشِ ورودها
Schedule::command('notify:birthdays')->dailyAt('09:00')->onOneServer();
Schedule::command('notify:subscription-expiry')->dailyAt('08:00')->onOneServer();
Schedule::command('notify:task-deadlines')->dailyAt('08:00')->onOneServer();
Schedule::command('notes:prune')->dailyAt('03:00')->onOneServer();
Schedule::command('import:process')->everyFiveMinutes()->withoutOverlapping();
