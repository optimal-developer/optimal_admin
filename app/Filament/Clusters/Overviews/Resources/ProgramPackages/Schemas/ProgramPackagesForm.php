<?php

namespace App\Filament\Clusters\Overviews\Resources\ProgramPackages\Schemas;

use App\Models\IbsnPrograms;
use App\Models\PackageType;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;

class ProgramPackagesForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->label('Slug')->default(Uuid::uuid4()->toString()),
                Select::make('package_type_id')->label('Kategori Paket')->options(PackageType::all()->pluck('name', 'id'))->placeholder('Pilih Kategori Paket')->required(),
                Select::make('isbn_program_id')->label('Program')->options(IbsnPrograms::all()->pluck('program_name', 'id'))->placeholder('Pilih Jenis Program')->required(),
                TextInput::make('name')->label('Nama Paket')->required(),
                TextInput::make('price')->label('Harga')->formatStateUsing(fn (string $state): string => ''.number_format($state, 0, ',', ''))->required(),
                FileUpload::make('images')
                    ->label('Gambar')
                    ->disk('public')
                    ->directory('program-packages')
                    ->visibility('private')
                    ->columnSpanFull(),
                TextInput::make('description')->label('Deskripsi')->columnSpanFull(),
            ]);
    }
}
