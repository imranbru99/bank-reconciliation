<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReconcileLine;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Reconcile', (string) ReconcileLine::query()->count())
                ->description('Reconcile records')
                ->color('primary'),
        ];
    }
}
