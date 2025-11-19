<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class TopCategoryWidget extends BaseWidget
{
    protected  string $view = 'filament.widgets.top-category-widget';
    protected int | string | array $columnSpan = [
        'md' =>12,
        'xl' => 4,
    ];
}
