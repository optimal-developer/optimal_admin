<?php

namespace App\Filament\Resources\Articles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\Hidden;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->disk('public')->visibility('public')->imageWidth(100)->imageHeight('auto')->label('Gambar'),
                TextColumn::make('article_category.category')->label('Kategori')
                    ->sortable(),
                TextColumn::make('title')->label('Judul')
                    ->extraAttributes(['style' => 'white-space: normal;'])
                    ->sortable()
                    ->searchable(),

                IconColumn::make('is_active')->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()->label('Edit')->icon('heroicon-s-pencil-square')->color('primary'),
                DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-s-trash')
                    ->color('danger'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
