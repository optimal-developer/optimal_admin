<?php

namespace App\Filament\Resources\IbsnPrograms\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;

class IbsnProgramsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                TextInput::make('program_name')->label('Nama Program')->columnSpanFull()
                    ->required(),
                Textarea::make('program_description')->label('Deskripsi Program')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('images')
                    ->label('Gambar')
                    ->disk('public')
                    ->directory('isbn-programs')
                    ->visibility('public')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios(['1:1'])
                    ->imageCropAspectRatio('1:1')
                    ->uploadingMessage('Mengunggah...')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/jpg'])
                    ->columnSpanFull()
                    ->required(),
                Hidden::make('created_by')->default(auth('web')->user()->id)
                    ->required(),
                Hidden::make('updated_by')->default(auth('web')->user()->id),
                Toggle::make('is_active')->label('Status')
                    ->required(),
            ]);
    }
}
