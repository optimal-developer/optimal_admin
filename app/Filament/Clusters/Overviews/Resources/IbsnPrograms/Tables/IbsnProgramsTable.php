<?php

namespace App\Filament\Clusters\Overviews\Resources\IbsnPrograms\Tables;

use App\Models\IbsnPrograms;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\URL;

class IbsnProgramsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('images')->label('Gambar')
                    ->getStateUsing(function (IbsnPrograms $record): string {
                        return $record->images ? "<img src='".URL::to('/storage', $record->images)."' width='100px'/>" : '<img src="'.URL::to('/placeholder.png').'" width="100px"/>';
                    })->html(),
                TextColumn::make('program_name')

                    ->label('Nama Program')
                    ->sortable()
                    ->formatStateUsing(fn (IbsnPrograms $record): string => '<div style="display: flex;flex-direction: column;"><b>'.ucwords(strtolower($record->program_name)).'</b><small>'.$record->program_description.'</small></div>')
                    ->html()
                    ->searchable(),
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
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
