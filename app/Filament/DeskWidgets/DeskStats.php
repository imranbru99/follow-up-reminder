<?php

namespace App\Filament\DeskWidgets;

use App\Models\FollowUp;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Follow-ups', (string) FollowUp::query()->count())
                ->description('Followtap records')
                ->color('primary'),
        ];
    }
}
