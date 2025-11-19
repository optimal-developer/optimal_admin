<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class TimeTrackerWidget extends Widget
{
    protected  string $view = 'filament.widgets.time-tracker-widget';

    // Mengatur lebar widget (misal: 8 kolom di layar besar)
    protected int | string | array $columnSpan = [
        'md' => 12,
        'xl' => 8,
    ];
}
