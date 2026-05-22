<?php

use Illuminate\Support\Facades\Route;

// دامنهٔ مرکزی — به پنل مدیر سامانه (Filament) هدایت می‌شود.
// اپلیکیشن مشتری روی دامنهٔ هر مستأجر سرو می‌شود (routes/tenant.php).
Route::get('/', fn () => redirect('/landlord'));
