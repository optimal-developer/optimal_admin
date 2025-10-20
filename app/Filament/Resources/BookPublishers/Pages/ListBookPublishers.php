<?php

namespace App\Filament\Resources\BookPublishers\Pages;

use App\Filament\Resources\BookPublishers\BookPublisherResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;


class ListBookPublishers extends ListRecords
{
    protected static string $resource = BookPublisherResource::class;
    protected static ?string $title = 'Daftar Penerbit/Distributor';
    protected static ?string $slug = 'book-publishers';


    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Penerbit/Distributor')->icon(Heroicon::Plus)->color('primary')->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
