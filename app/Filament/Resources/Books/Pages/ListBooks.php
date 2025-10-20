<?php

namespace App\Filament\Resources\Books\Pages;

use App\Filament\Resources\Books\BookResource;
use BladeUI\Icons\Components\Icon;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBooks extends ListRecords
{
    protected static string $resource = BookResource::class;
    protected static ?string $title = 'Daftar Buku';
    protected static ?string $slug = 'books';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Tambah Buku')
                ->icon('heroicon-s-plus')
                ->color('primary')
                ->visible(fn (): bool => static::getResource()::canCreate()),
        ];
    }
}
