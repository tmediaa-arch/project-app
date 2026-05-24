<?php

use Illuminate\Support\Facades\Route;

// دامنهٔ مرکزی — به پنل مدیر سامانه (Filament) هدایت می‌شود.
// اپلیکیشن مشتری روی دامنهٔ هر مستأجر سرو می‌شود (routes/tenant.php).
$centralDomains = array_values(array_filter(
    (array) config('tenancy.central_domains', []),
));

foreach ($centralDomains as $domain) {
    Route::domain($domain)->get('/', fn () => redirect('/landlord'));
}
