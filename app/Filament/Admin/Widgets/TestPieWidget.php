<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\PieChartWidget;

class TestPieWidget extends PieChartWidget
{
    protected static ?string $heading = 'Test pieChart';

    protected function getData(): array
    {
        return [
            'datasets' => [
                [
                    'label' => 'My First Dataset',
                    'data' => [300, 50, 100],
                    'backgroundColor' => [
                        'rgb(255, 99, 132)',
                        'rgb(54, 162, 235)',
                        'rgb(255, 205, 86)'
                      ], 
                ],
            ],
            'labels' => ['Red',
    'Blue',
    'Yellow'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
