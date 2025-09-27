<?php

namespace App\Filament\Resources\Users;
use VodafoneZiggoNL\MultiWidget\MultiWidget;

class IsbnOverviewWidget extends MultiWidget
{


    public function shouldPersistMultiWidgetTabsInSession(): bool
    {
        return true;
    }
}
