<?php

namespace App\Filament\Resources\Majors\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;
use App\Models\Institution;
use Filament\Forms\Components\Select;

class MajorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                Select::make('institution_id')
                ->label('Kampus/Instansi')
                ->options(Institution::all()->pluck('name', 'id'))->hidden()
                ->placeholder('Pilih Kampus/Instansi')
                    ->required(),
                TextInput::make('major_name')
                    ->required(),
                Hidden::make('created_by')
                    ->default(auth('web')->user()->id)
                    ->required(),
                Hidden::make('updated_by')
                    ->default(auth('web')->user()->id),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->inline(false)
                    ->default(true)
                    ->required(),
            ]);
    }
}
