<?php

namespace App\Filament\Resources\BookWritters\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;


class BookWritterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                TextInput::make('name')->label('Nama Penulis')
                    ->required(),
                Select::make('role_writter_id')->options(\App\Models\RoleWritter::all()->pluck('role', 'id'))
                    ->placeholder('Pilih Peran Penulis')
                    ->required(),
                Select::make('institution')->options(\App\Models\Institution::all()->pluck('name', 'id'))
                    ->placeholder('Pilih Kampus/Institusi')
                    ->required(),
                Select::make('major')->options(\App\Models\Major::all()->pluck('major_name', 'id'))
                    ->placeholder('Pilih Jurusan')
                    ->required(),
                TextInput::make('profession')->label('Profesi')
                    ->required(),
                Hidden::make('created_by')->default(auth('web')->user()->id)
                    ->required(),
                Toggle::make('is_active')->label('Aktif')
                    ->required(),
            ]);
    }
}
