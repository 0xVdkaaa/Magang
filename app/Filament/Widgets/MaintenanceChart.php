<?php

namespace App\Filament\Widgets;

use App\Models\Maintenance;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;

class MaintenanceChart extends ChartWidget
{
    protected static ?string $heading = 'Maintenance Cost Chart';

    protected static ?string $maxHeight = '300px';

    public function getHeading(): string|Htmlable|null
    {
        return __('dashboard.widgets.charts.maintenance_cost.label');
    }

    protected function getData(): array
    {
        $months = collect([
            'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December',
        ]);

        // Group by month in PHP: the previous MONTH(created_at) raw query
        // is MySQL-only and throws "no such function: MONTH" on SQLite
        // (the production DB), which made this widget fail with a 500
        // and left its dashboard card blank.
        $data = Maintenance::query()
            ->whereYear('created_at', now()->year)
            ->get(['total', 'created_at'])
            ->groupBy(fn ($maintenance) => (int) $maintenance->created_at->format('m'))
            ->map(fn ($rows) => $rows->sum('total'));

        return [
            'datasets' => [
                [
                    'label' => 'Maintenance Cost',
                    'data' => $months->map(function ($month, $index) use ($data) {
                        return $data->get($index + 1, 0);
                    }),
                ],
            ],
            'labels' => $months,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
