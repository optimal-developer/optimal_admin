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
                Select::make('category_id')->label('Kategori Paket')->options(\App\Models\PackageCategory::all()->pluck('name', 'id'))->placeholder('Pilih Kategori Paket')->required(),
                Select::make('package_type_id')->label('Jenis Paket')->options(PackageType::all()->pluck('name', 'id'))->placeholder('Pilih Jenis Paket')->required(),
                Select::make('isbn_program_id')->label('Program')->options(IbsnPrograms::all()->pluck('program_name', 'id'))->placeholder('Pilih Jenis Program')->required(),
                TextInput::make('name')->label('Nama Paket')->required(),
                TextInput::make('price')->label('Harga')->required(),
                TextInput::make('description')->label('Deskripsi')->columnSpanFull(),
            ]);
    }
}
