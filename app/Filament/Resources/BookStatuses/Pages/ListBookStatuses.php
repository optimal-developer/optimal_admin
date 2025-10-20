<?php

namespace App\Filament\Resources\BookStatuses\Pages;

use App\Filament\Resources\BookStatuses\BookStatusResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Icons\Heroicon;

class ListBookStatuses extends ListRecords
{
    protected static string $resource = BookStatusResource::class;
    protected static ?string $title = 'Daftar Status Buku';
    protected static ?string $slug = 'book-statuses';





    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Tambah Status Buku')->icon(Heroicon::Plus)->color('primary')->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }



}
