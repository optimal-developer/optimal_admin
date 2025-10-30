<?php

namespace App\Filament\Resources\EventTransactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Date;
use PhpParser\Node\Stmt\Label;
use Ramsey\Uuid\Type\Time;
use Ramsey\Uuid\Uuid;


class EventTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                Select::make('event_type_id')
                    ->label('Jenis Acara')
                    ->placeholder('Pilih Jenis Acara')
                    ->options(\App\Models\EventType::all()->pluck('name', 'id'))
                    ->required(),
                TextInput::make('event_type')->default(fn($get) => $get('event_type_id')->name)->hidden(),
                TextInput::make('event_name')->label('Nama Acara')
                    ->required(),
                TextInput::make('username')
                    ->label('Nama Peserta')
                    ->required(),
                TextInput::make('phone_number')
                    ->label('Nomor Telepon')
                    ->tel()
                    ->required(),
                DatePicker::make('event_date')
                    ->label('Tanggal Acara')
                    ->displayFormat('d F Y')
                    ->native(false)
                    ->required(),
                TimePicker::make('event_time')
                    ->label('Waktu Acara')
                    ->native(false)
                    ->displayFormat('H:i')
                    ->required(),
                TextInput::make('event_location')
                    ->label('Lokasi Acara')
                    ->required(),
                TextInput::make('event_price')->label('Jumlah Pembayaran')->readOnly()->default(0)
                    ->required(),
                Select::make('event_status_id')
                    ->label('Status Acara')
                    ->placeholder('Pilih Status Acara')
                    ->options(\App\Models\EventStatus::all()->pluck('name', 'id'))
                    ->required(),
            ]);
    }
}
