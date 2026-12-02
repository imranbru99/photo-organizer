<?php

namespace App\Filament\DeskWidgets;

use App\Models\PhotoRoll;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Photos', (string) PhotoRoll::query()->count())
                ->description('Rollbox records')
                ->color('primary'),
        ];
    }
}
