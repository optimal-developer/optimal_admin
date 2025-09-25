<?php

namespace App\Filament\Resources\Users;

use App\Models\IbsnPrograms;
use App\Models\Institution;
use App\Models\Major;
use VodafoneZiggoNL\MultiWidget\MultiWidget;

class IsbnOverviewWidget extends MultiWidget
{
    public array $widgets = [
        Institution::class,
        Major::class,
        IbsnPrograms::class,
    ];

    public function shouldPersistMultiWidgetTabsInSession(): bool
    {
        return true;
    }
}
