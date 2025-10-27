<?php

namespace App\Filament\Resources\Books\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BooksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('cover')
                    ->label('Cover Buku')
                    ->disk('public')
                    ->visibility('public')
                    ->imageWidth(60)
                    ->imageHeight('auto')
                    ->defaultImageUrl('https://via.placeholder.com/150')
                    ->square(),
                TextColumn::make('title')->label('Judul')
                    ->description(function ($record) {
                        $authors = $record->book_authors->pluck('book_writter.name');
                        $badges = $authors->map(function ($author) {
                            return "<span class='bg-gray-200 text-gray-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full'>{$author}</span>";
                        });

                        return new \Illuminate\Support\HtmlString($badges->implode(' '));
                    })
                    ->extraAttributes(['style' => 'white-space: normal;'])
                    ->searchable()
                    ->sortable(),

                TextColumn::make('categories_list')
                    ->label('Kategori Pustaka')
                    ->getStateUsing(function ($record): array {
                        return $record->categories->pluck('category')->all();
                    })
                    ->formatStateUsing(function ($state): \Illuminate\Support\HtmlString {
                        $badges = collect($state)->map(function (string $category): string {
                            return "<span class='bg-blue-200 text-blue-800 text-xs font-medium me-2 px-2.5 py-0.5 rounded-full'>{$category}</span>";
                        });

                        return new \Illuminate\Support\HtmlString($badges->implode(' '));
                    })
                    ->html(),
                TextColumn::make('isbn')->label('ISBN')
                    ->formatStateUsing(fn(string $state): string => $state ? $state : '-')->extraAttributes(['style' => 'white-space: normal;'])
                    ->searchable(),
                // TextColumn::make('description')->label('Keterangan')->formatStateUsing(fn (string $state): string => substr($state, 0, 180).'...')->extraAttributes(['style' => 'white-space: normal;'])->html(),
                TextColumn::make('status.status')->label('Status')
                    ->sortable(),
                IconColumn::make('is_active')->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->modifyQueryUsing(function (Builder $query): Builder {
                return $query->where('program_category', auth('web')->user()->program_category);
            })
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
