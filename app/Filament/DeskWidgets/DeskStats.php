<?php

namespace App\Filament\DeskWidgets;

use App\Models\WeekEvent;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Week', (string) WeekEvent::query()->count())
                ->description('Weekcal records')
                ->color('primary'),
        ];
    }
}
