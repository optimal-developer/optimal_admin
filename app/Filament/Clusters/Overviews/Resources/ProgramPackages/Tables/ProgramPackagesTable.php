<?php

namespace App\Filament\Clusters\Overviews\Resources\ProgramPackages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProgramPackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('program.program_name')->label('Jenis Program')->sortable(),
                TextColumn::make('category.name')->label('Kategori Paket')->sortable(),
                TextColumn::make('package_type.name')->label('Jenis Paket')->sortable(),
                TextColumn::make('name')->label('Nama Paket')->sortable(),
                TextColumn::make('price')->label('Harga')->formatStateUsing(fn (string $state): string => 'Rp. '.number_format($state, 0, ',', '.'))->sortable(),
                TextColumn::make('description')->label('Deskripsi'),
                TextColumn::make('created_at')->label('Dibuat pada')->dateTime('d M Y')->sortable(),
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
