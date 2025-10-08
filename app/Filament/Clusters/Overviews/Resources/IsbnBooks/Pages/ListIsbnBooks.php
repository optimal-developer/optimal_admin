<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnBooks\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnBooks\IsbnBookResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;


class ListIsbnBooks extends ListRecords
{
    protected static string $resource = IsbnBookResource::class;
    protected static ?string $title = 'Buku ISBN';
    protected static ?string $pageTitle = 'Buku ISBN';
    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Buku ISBN')->icon(Heroicon::Plus)->color('primary'),
        ];
    }
}
