<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnBooks\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;


class IsbnBookForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('major_id')
                    ->label('Jurusan')
                    ->options(\App\Models\Major::all()->pluck('major_name', 'id'))
                    ->placeholder('Pilih Jurusan')
                    ->required(),
                TextInput::make('title')->label('Judul Buku')->placeholder('Judul Buku')
                    ->required(),
                Hidden::make('created_by')->default(auth('web')->user()->id)
                    ->required(),
                Hidden::make('updated_by')->default(auth('web')->user()->id),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
