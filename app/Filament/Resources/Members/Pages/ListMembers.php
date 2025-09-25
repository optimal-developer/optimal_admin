<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListMembers extends ListRecords
{
    protected static string $resource = MemberResource::class;
    protected static ?string $title = 'Pelanggan';
    protected static ?string $pageTitle = 'Pelanggan';


    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Pelanggan')->icon(Heroicon::Plus)->color('primary'),
        ];
    }


}
