<?php
namespace App\Filament\Widgets;

use App\Models\IsbnProgramTransaction;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\Task; // Asumsi model Task ada

class MyTasksTable extends BaseWidget
{
    // Mengatur agar tabel ini mengambil lebar penuh di baris bawah
    protected int | string | array $columnSpan = 'full';

    // Judul widget
    protected static ?string $heading = 'My Tasks';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                // Query dummy atau real data
                IsbnProgramTransaction::query()->latest()->limit(5)
            )
            ->columns([
                // 1. Kolom Nama Task & Tanggal (Digabung)
                Tables\Columns\TextColumn::make('title')
                    ->label('Task Name')
                    ->description(fn (IsbnProgramTransaction $record) => $record->due_date->format('F d, Y') . ' • ' . $record->category)
                    ->weight('bold')
                    ->color('gray')
                    ->searchable(),

                // 2. Kolom Status (Badge Pill)
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Upcoming' => 'danger',    // Merah muda/Peach
                        'In Progress' => 'warning', // Kuning
                        'Completed' => 'success',   // Hijau/Biru (sesuaikan di panel provider)
                        default => 'gray',
                    })
                    // Kita bisa inject CSS class custom untuk warna spesifik "Taskie" jika mau
                    ->extraAttributes([
                        'class' => 'capitalize font-medium px-3 py-1 rounded-full'
                    ]),

                // 3. Kolom Progress Bar (Custom View)
                Tables\Columns\ViewColumn::make('progress')
                    ->label('Progress')
                    ->view('filament.tables.columns.progress-pill')
                    ->alignment('center'),

                // 4. Kolom Stats (Comments & Files)
                // Karena standar Filament tidak punya "2 ikon bersebelahan dengan angka", kita pakai View
                Tables\Columns\ViewColumn::make('stats')
                    ->label('Stats')
                    ->view('filament.tables.columns.task-stats'),

                // 5. Kolom Team (Stacked Avatars)
                Tables\Columns\ImageColumn::make('users.avatar')
                    ->circular()
                    ->stacked()
                    ->limit(3) // Tampilkan 3 user, sisanya "+X"
                    ->label('Team'),
            ])
            ->paginated(false) // Sembunyikan pagination jika ingin tampilan compact
            ->defaultSort('created_at', 'desc');
    }
}
