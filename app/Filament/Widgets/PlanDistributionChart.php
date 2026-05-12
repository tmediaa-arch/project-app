<?php

namespace App\Filament\Widgets;

use App\Models\Central\Plan;
use App\Models\Central\Tenant;
use Filament\Widgets\ChartWidget;

/**
 * نمودارِ توزیعِ پلن‌ها — چه تعداد میزکار روی هر پلن نشسته‌اند.
 */
class PlanDistributionChart extends ChartWidget
{
    protected ?string $heading = 'توزیعِ پلن‌ها';

    protected int|string|array $columnSpan = 1;

    protected function getData(): array
    {
        $plans = Plan::orderBy('tier')->get(['id', 'name']);
        $labels = [];
        $data = [];

        foreach ($plans as $plan) {
            $labels[] = $plan->name;
            $data[] = Tenant::where('plan_id', $plan->id)->where('status', 'active')->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'تعدادِ میزکار',
                    'data' => $data,
                    'backgroundColor' => ['#a5b4fc', '#6366f1', '#3730a3', '#facc15', '#fb923c'],
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
