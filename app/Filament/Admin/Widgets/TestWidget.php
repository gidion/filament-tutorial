<?php

namespace App\Filament\Admin\Widgets;

use App\Models\User;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class TestWidget extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('New Users', User::count())
            ->description('New Users that have joined')
            ->descriptionIcon('heroicon-m-user-group', IconPosition::Before)
            ->chart([1, 2, 3, 4, 5, 6, 7, 8, 9, 10])
            ->color('success')
            ,
            Stat::make('Users', User::count())
            ->description('Existing Users.')
            ->descriptionIcon('heroicon-m-user-group', IconPosition::Before)
            ->chart([2, 3, 4, 5, 6, 7, 8, 9, 10, 11])
            ->color('info')
            ,
        ];
    }
}
