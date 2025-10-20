<?php

namespace App\Filament\Resources\BookWritters\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BookWrittersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nama Penulis')
                    ->searchable(),
                TextColumn::make('institution.name')->label('Kampus/Instansi')
                    ->sortable(),
                TextColumn::make('major.major_name')->label('Jurusan')
                    ->sortable(),
                TextColumn::make('profession')->label('Profesi')
                    ->searchable(),
                IconColumn::make('is_active')->label('Aktif')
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
