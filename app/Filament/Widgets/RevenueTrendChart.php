<?php

namespace App\Filament\Widgets;

use App\Models\Central\Invoice;
use App\Models\Central\Tenant;
use Filament\Widgets\ChartWidget;

/**
 * نمودارِ روندِ ۶ ماهِ گذشته — مشتریانِ تازه و درآمد.
 */
class RevenueTrendChart extends ChartWidget
{
    protected ?string $heading = 'روندِ رشد مشتری و درآمد — ۶ ماهِ گذشته';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $labels = [];
        $newTenants = [];
        $revenue = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $labels[] = $month->locale('fa')->isoFormat('jMMMM');
            $start = $month->copy()->startOfMonth();
            $end = $month->copy()->endOfMonth();

            $newTenants[] = Tenant::whereBetween('created_at', [$start, $end])->count();
            $revenue[] = (float) Invoice::where('status', 'paid')
                ->whereBetween('paid_at', [$start, $end])
                ->sum('amount') / 10_000_000; // بر حسبِ میلیون تومان
        }

        return [
            'datasets' => [
                [
                    'label' => 'مشتریانِ تازه',
                    'data' => $newTenants,
                    'borderColor' => 'rgb(99, 102, 241)',
                    'backgroundColor' => 'rgba(99, 102, 241, 0.15)',
                    'tension' => 0.35,
                    'yAxisID' => 'y',
                ],
                [
                    'label' => 'درآمد (میلیون تومان)',
                    'data' => $revenue,
                    'borderColor' => 'rgb(16, 185, 129)',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.15)',
                    'tension' => 0.35,
                    'yAxisID' => 'y1',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'scales' => [
                'y' => [
                    'type' => 'linear',
                    'position' => 'left',
                    'title' => ['display' => true, 'text' => 'تعدادِ مشتری'],
                ],
                'y1' => [
                    'type' => 'linear',
                    'position' => 'right',
                    'title' => ['display' => true, 'text' => 'میلیون تومان'],
                    'grid' => ['drawOnChartArea' => false],
                ],
            ],
        ];
    }
}
