<?php

namespace App\Filament\Resources\Majors\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Actions\Action;

class MajorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('slug')->hidden()->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(false),
                TextColumn::make('institution.name')->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(false),
                TextColumn::make('major_name')->label('Nama Jurusan')
                    ->searchable(),
                TextColumn::make('created_by_user.name')
                ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('updated_by_user.name')
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('is_active')->label('Status')->formatStateUsing(fn (bool $state): string => $state ? 'Aktif' : 'Tidak Aktif')->badge()->color(fn (bool $state): string => $state ? 'success' : 'danger'),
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
                    DeleteBulkAction::make()->requiresConfirmation(true)->label('Hapus Data Terpilih')->color('danger'),
                ]),
            ])->emptyStateActions([
                Action::make('create')
                    ->label('Tambah Jurusan')
                    ->url('/admin/majors/create')
                    ->icon('heroicon-m-plus')
                    ->button(),
            ]);
    }
}
