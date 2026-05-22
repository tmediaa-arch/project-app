<?php

namespace Database\Seeders;

use App\Models\Central\Plan;
use App\Models\Central\SystemAdmin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * سیدِرِ پایگاه‌دادهٔ مرکزی (landlord).
 *
 * یک اپراتورِ اولیه برای ورود به پنل و سه پلنِ نمونه می‌سازد.
 * اجرا: php artisan db:seed --class=LandlordSeeder
 */
class LandlordSeeder extends Seeder
{
    public function run(): void
    {
        // اپراتورِ نخستِ پنل مدیر سامانه.
        SystemAdmin::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'مدیر سامانه',
                'password' => Hash::make('password'),
                'role' => 'super_admin',
                'is_active' => true,
            ],
        );

        // پلن‌های نمونه — feature_flags نقشِ «دسترسی/مجوز» و
        // user_limit/storage_quota نقشِ «محدودیت» را بازی می‌کنند.
        $plans = [
            [
                'name' => 'پایه',
                'slug' => 'basic',
                'tier' => 1,
                'price' => 0,
                'user_limit' => 5,
                'storage_quota_bytes' => 1073741824, // ۱ گیگابایت
                'feature_flags' => [
                    'gantt' => false, 'secretariat' => false, 'online_meeting' => false,
                    'crm_finance' => false, 'advanced_meeting' => false, 'guests' => false,
                    'white_label' => false, 'custom_domain' => false, 'monitoring' => false,
                    'project_chat' => false, 'weighted_progress' => false,
                ],
            ],
            [
                'name' => 'تجاری',
                'slug' => 'commercial',
                'tier' => 2,
                'price' => 2000000,
                'user_limit' => 25,
                'storage_quota_bytes' => 10 * 1073741824, // ۱۰ گیگابایت
                'feature_flags' => [
                    'gantt' => true, 'secretariat' => true, 'online_meeting' => true,
                    'crm_finance' => false, 'advanced_meeting' => false, 'guests' => true,
                    'white_label' => false, 'custom_domain' => false, 'monitoring' => true,
                    'project_chat' => true, 'weighted_progress' => true,
                ],
            ],
            [
                'name' => 'پیشرفته',
                'slug' => 'advanced',
                'tier' => 3,
                'price' => 5000000,
                'user_limit' => 100,
                'storage_quota_bytes' => 100 * 1073741824, // ۱۰۰ گیگابایت
                'feature_flags' => [
                    'gantt' => true, 'secretariat' => true, 'online_meeting' => true,
                    'crm_finance' => true, 'advanced_meeting' => true, 'guests' => true,
                    'white_label' => true, 'custom_domain' => true, 'monitoring' => true,
                    'project_chat' => true, 'weighted_progress' => true,
                ],
            ],
        ];

        foreach ($plans as $plan) {
            Plan::firstOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
