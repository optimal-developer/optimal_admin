<?php

namespace App\Filament\Resources\BookWritters\Pages;

use App\Filament\Resources\BookWritters\BookWritterResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListBookWritters extends ListRecords
{
    protected static string $resource = BookWritterResource::class;
    protected static ?string $title = 'Daftar Penulis';
    protected static ?string $slug = 'book-writters';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Penulis')->icon(Heroicon::Plus)->color('primary')->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
