<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Services\PlanFeatureService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware «دروازه‌بندیِ ویژگی بر اساسِ پلن».
 *
 * استفاده: `Route::middleware('plan.feature:gantt')`
 *
 * اگر پلنِ فعالِ میزکار این ویژگی را نداشته باشد، با کد ۴۰۲ Payment Required
 * و یک بدنهٔ ساختیافته پاسخ می‌دهد تا فرانت بتواند مودالِ ارتقا را نمایش دهد.
 */
class EnsurePlanFeature
{
    public function __construct(private readonly PlanFeatureService $plans) {}

    public function handle(Request $request, Closure $next, string $feature): Response
    {
        if ($this->plans->hasFeature($feature)) {
            return $next($request);
        }

        return response()->json([
            'success' => false,
            'message' => $this->messageFor($feature),
            'data' => [
                'reason' => 'plan_feature_missing',
                'feature_key' => $feature,
                'current_plan' => $this->plans->currentPlanName(),
            ],
        ], 402);
    }

    /** پیامِ خطای فارسی به‌ازای هر ویژگی. */
    private function messageFor(string $feature): string
    {
        $labels = [
            'gantt' => 'گانت',
            'secretariat' => 'دبیرخانه',
            'crm_finance' => 'پروندهٔ مالیِ مشتری',
            'online_meeting' => 'جلسهٔ آنلاین',
            'advanced_meeting' => 'صورت‌جلسهٔ پیشرفته',
            'guests' => 'کاربرِ مهمان',
            'white_label' => 'سفیدبرچسب',
            'custom_domain' => 'دامنهٔ سفارشی',
            'monitoring' => 'مانیتورینگ',
        ];
        $label = $labels[$feature] ?? $feature;

        return "این بخش («{$label}») در پلنِ فعلیِ میزکارِ شما در دسترس نیست. برای استفاده، پلنِ خود را ارتقا دهید.";
    }
}
