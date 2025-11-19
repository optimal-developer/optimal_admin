<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TaskSummaryStats extends BaseWidget
{
    protected string $view = 'filament.widgets.task-summary-stats';
    protected int | string | array $columnSpan = [
        'md' => 12,
        'xl' => 8,
    ];


}
