<?php

namespace App\Filament\Resources\Books\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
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
                ImageColumn::make('image')->label('Cover Buku')
                    ->sortable(),
                TextColumn::make('title')->label('Judul Buku')
                    ->searchable(),
                TextColumn::make('author')->label('Penulis')
                    ->sortable(),
                TextColumn::make('editor')->label('Editor')
                    ->sortable(),
                TextColumn::make('publisher')->label('Distributor/Penerbit')
                    ->sortable(),
                TextColumn::make('isbn')->label('ISBN')
                    ->searchable(),
                TextColumn::make('edition')->label('Edisi')
                    ->searchable(),
                TextColumn::make('estimation')
                    ->date()
                    ->sortable(),
                TextColumn::make('category')->label('Kategori Pustaka')
                    ->sortable(),
                TextColumn::make('status.name')->label('Status')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
