<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use Filament\Support\Icons\Heroicon;
use Filament\Resources\Pages\ViewRecord;

class ViewMember extends ViewRecord
{
    protected static string $resource = MemberResource::class;
    protected static ?string $title = 'Detail Pelanggan';
    protected static ?string $pageTitle = 'Detail Pelanggan';

    protected function getHeaderActions(): array
    {
        return [
            //
        ];
    }
}
