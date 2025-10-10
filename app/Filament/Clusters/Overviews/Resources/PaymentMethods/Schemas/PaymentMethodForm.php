<?php

namespace App\Filament\Clusters\Overviews\Resources\PaymentMethods\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PaymentMethodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')->label('Nomor Rekening')
                    ->required(),
                TextInput::make('name')->label('Nama Bank')
                    ->required(),
                TextInput::make('description')->label('Deskripsi')
                    ->required()->columnSpanFull(),
                FileUpload::make('icon')
                    ->label('Icon')
                    ->disk('public')
                    ->directory('payment-methods')
                    ->visibility('public')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios(['1:1'])
                    ->imageCropAspectRatio('1:1')
                    ->uploadingMessage('Mengunggah...')
                    ->acceptedFileTypes(['image/*'])
                    ->columnSpanFull()
                    ->required(),
                FileUpload::make('icon_active')
                    ->label('Aktif Icon')
                    ->disk('public')
                    ->directory('payment-methods')
                    ->visibility('public')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatios(['1:1'])
                    ->imageCropAspectRatio('1:1')
                    ->uploadingMessage('Mengunggah...')
                    ->acceptedFileTypes(['image/*'])
                    ->columnSpanFull()
                    ->required(),
                Hidden::make('created_by')->default(auth('web')->user()->id)
                    ->required(),
                Hidden::make('updated_by')->default(auth('web')->user()->id),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
