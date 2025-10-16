<?php

namespace App\Filament\Resources\Books\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover')->label('Cover Buku')
                    ->disk('public')
                    ->visibility('public')
                    ->imageWidth(100)
                    ->imageHeight('auto')
                    ->sortable(),
                TextColumn::make('title')->label('Judul Buku')
                    ->searchable()
                    ->description(fn ($record) => $record->book_authors->pluck('userWritter.name')->filter()->implode(', ')),
                TextColumn::make('category.category')->label('Kategori Pustaka')
                    ->sortable(),
                TextColumn::make('publisher.name')->label('Distributor/Penerbit')
                    ->sortable(),
                TextColumn::make('isbn')->label('ISBN')
                    ->searchable(),
                TextColumn::make('edition')->label('Edisi')
                    ->searchable(),

                TextColumn::make('status.status')->label('Status')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
