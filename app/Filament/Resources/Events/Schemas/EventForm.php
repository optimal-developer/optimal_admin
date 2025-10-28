<?php

namespace App\Filament\Resources\Events\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TimePicker;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Flex;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('program_category')
                    ->default(auth('web')->user()->program_category)
                    ->required(),
                Hidden::make('slug')
                    ->default(Uuid::uuid4()->toString())
                    ->required(),
                Select::make('event_type_id')
                    ->label('Jenis Acara')
                    ->searchable()
                    ->placeholder('Pilih Jenis Acara')
                    ->options(\App\Models\EventType::all()->pluck('name', 'id'))
                    ->suffixAction(
                        // Tolong saat user menambahkan jenis acara baru dengan nama yang sudah ada dikasih peringatan
                        Action::make('add_new_type')
                            ->label('Tambah Jenis Acara Baru')
                            ->icon('heroicon-o-plus-circle')
                            ->modalHeading('Tambah Jenis Acara Baru')
                            ->modalSubmitActionLabel('Tambah')
                            ->modalCancelActionLabel('Batal')
                            ->schema([
                                TextInput::make('type')
                                    ->label('Jenis Acara Baru')
                                    ->required(),
                            ])->action(function (array $data, $get, $set) {
                                if (\App\Models\EventType::where('name', $data['type'])->exists()) {
                                    Notification::make()->danger()->title('Jenis Acara dengan nama ' . $data['type'] . ' sudah ada')->send();
                                    return;
                                }
                                $newCategory = \App\Models\EventType::create([
                                    'slug' => Uuid::uuid4()->toString(),
                                    'name' => $data['type'],
                                    'description' => $data['type'],
                                    'created_by' => auth('web')->user()->id,
                                    'created_at' => now(),
                                ]);
                                $currentCategories = $get('event_type_id');
                                $currentCategories = $newCategory->id;
                                $set('event_type_id', $currentCategories);
                            })
                    )
                    ->required(),
                TextInput::make('title')->label('Judul')
                    ->required(),
                RichEditor::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('image')
                    ->label('Cover Acara')
                    ->image()
                    ->disk('public')
                    ->directory('events')
                    ->visibility('public')
                    ->columnSpanFull()
                    ->required(),
                Flex::make([
                    DatePicker::make('event_date')
                        ->label('Tanggal Acara')
                        ->native(false)
                        ->displayFormat('d F Y')
                        ->locale('id')
                        ->required(),
                    TimePicker::make('event_time')
                        ->native(false)
                        ->displayFormat('H:i')
                        ->locale('id')
                        ->label('Waktu Acara')
                        ->required(),
                ]),
                TextInput::make('location')->label('Lokasi')
                    ->required(),
                TextInput::make('group_url')
                    ->label('Link Grup')
                    ->url(),
                TextInput::make('registration_cost')
                    ->label('Biaya Pendaftaran')
                    ->numeric(),
                Hidden::make('created_by')
                    ->label('Dibuat oleh')
                    ->default(auth('web')->user()->id)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->inline(false)
                    ->required(),
            ]);
    }
}
