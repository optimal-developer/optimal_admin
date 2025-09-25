<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Ramsey\Uuid\Uuid;
use App\Models\Institution;
use App\Models\Major;
use Filament\Forms\Components\Hidden;



class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->label('Slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                TextInput::make('full_name')->label('Nama Lengkap beserta Gelar')
                    ->required(),
                TextInput::make('phone_number')->label('Nomor Telepon')
                    ->tel()
                    ->required(),
                Select::make('institution')->label('Kampus/Institusi')->options(Institution::all()->pluck('name', 'id'))->placeholder('Pilih Kampus/Institusi')
                    ->required(),
                Select::make('major')->label('Jurusan')->options(Major::all()->pluck('major_name', 'id'))->placeholder('Pilih Jurusan')
                    ->required(),
                TextInput::make('position')->label('Jabatan')
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->required(),
                Toggle::make('is_active')->label('Aktif')
                    ->required(),
            ]);
    }
}
