<?php

namespace App\Filament\Resources\Events\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->disk('public')
                    ->visibility('public')
                    ->imageWidth(100)
                    ->imageHeight('auto')
                    ->label('Gambar'),
                TextColumn::make('title')->label('Judul Acara')
                    ->searchable(),
                TextColumn::make('event_type.name')->label('Jenis Acara')
                    ->sortable(),
                TextColumn::make('group_url')->label('Link Acara')
                    ->searchable(),
                IconColumn::make('is_active')->label('Status')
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
