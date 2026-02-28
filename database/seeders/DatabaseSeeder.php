<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * سیدِرِ ریشه.
 *
 * این کلاس هم برای پایگاه‌دادهٔ مرکزی (php artisan db:seed) و هم برای
 * پایگاه‌دادهٔ هر مستأجر (php artisan tenants:seed) فراخوانی می‌شود.
 * دادهٔ اولیه (پلن‌های پیش‌فرض، اپراتورِ نخست، ...) در فازِ بعد افزوده می‌شود.
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // در حالِ حاضر دادهٔ پیش‌فرضی seed نمی‌شود.
    }
}
