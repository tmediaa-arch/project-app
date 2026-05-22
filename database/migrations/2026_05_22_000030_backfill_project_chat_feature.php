<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * پُر کردنِ پرچمِ ویژگیِ `project_chat` در `plans.feature_flags` برای پلن‌های موجود.
 *
 * قانون نگاشت بر اساسِ tier:
 *  - tier = 1 (پایه)           → project_chat = false
 *  - tier >= 2 (تجاری/پیشرفته) → project_chat = true
 *
 * این migration در پایگاه‌دادهٔ مرکزی (landlord) اجرا می‌شود. اگر کلید قبلاً
 * وجود داشته باشد، دست‌نخورده باقی می‌ماند.
 */
return new class extends Migration
{
    public function up(): void
    {
        $plans = DB::table('plans')->select('id', 'tier', 'feature_flags')->get();

        foreach ($plans as $plan) {
            $flags = is_string($plan->feature_flags)
                ? (json_decode($plan->feature_flags, true) ?: [])
                : (array) ($plan->feature_flags ?? []);

            if (array_key_exists('project_chat', $flags)) {
                continue; // قبلاً تنظیم شده — دست نمی‌زنیم
            }

            $flags['project_chat'] = ((int) $plan->tier) >= 2;

            DB::table('plans')->where('id', $plan->id)->update([
                'feature_flags' => json_encode($flags, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        $plans = DB::table('plans')->select('id', 'feature_flags')->get();

        foreach ($plans as $plan) {
            $flags = is_string($plan->feature_flags)
                ? (json_decode($plan->feature_flags, true) ?: [])
                : (array) ($plan->feature_flags ?? []);

            if (! array_key_exists('project_chat', $flags)) {
                continue;
            }

            unset($flags['project_chat']);

            DB::table('plans')->where('id', $plan->id)->update([
                'feature_flags' => json_encode($flags, JSON_UNESCAPED_UNICODE),
                'updated_at' => now(),
            ]);
        }
    }
};
