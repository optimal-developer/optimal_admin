<?php

namespace App\Filament\Clusters\Overviews\Resources\PackageTypes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class PackageTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('category_id')
                    ->label('Kategori Paket')
                    ->options(\App\Models\PackageCategory::active()->pluck('name', 'id'))
                    ->placeholder('Pilih Kategori Paket')
                    ->live()
                    ->required(),
                TextInput::make('member_total')
                    ->label('Jumlah Member')
                    ->numeric()
                    ->default(1)
                    ->minValue(1)
                    ->maxValue(10)
                    ->hidden(fn ($get) => $get('category_id') != 3)
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('description')
                    ->required(),
            ]);
    }
}
