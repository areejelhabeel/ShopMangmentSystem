<?php

namespace App\Filament\Widgets;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class BudgetBurnRateChart extends ChartWidget
{
    protected ?string $heading = 'Budget Burn Rate';

protected static bool $isLazy = true;
    protected static ?int $sort = 12;

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $startDate = Carbon::now()->subMonths(5)->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $months = collect();
        $cursor = $startDate->copy();

        while ($cursor->lte($endDate)) {
            $months->push($cursor->copy());
            $cursor->addMonth();
        }

        
        $labels = [];
        $data = [];

        foreach ($months as $month) {
            $labels[] = $month->format('M Y');
            $data[] = rand(5000, 20000);
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Burn Rate',
                    'data' => $data,
                    'fill' => 'start',
                    'borderColor' => '#ef4444',
                ],
            ],
        ];
    }}