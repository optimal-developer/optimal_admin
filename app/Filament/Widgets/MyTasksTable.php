<?php
namespace App\Filament\Widgets;

use App\Models\IsbnProgramTransaction;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables;
use Filament\Tables\Table;

class MyTasksTable extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Transaksi ISBN Terbaru';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                IsbnProgramTransaction::query()
                    ->with(['isbn_program', 'pack', 'status'])
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('transaction_code')
                    ->label('No. Pesanan')
                    ->description(function (IsbnProgramTransaction $record): string {
                        $date = $record->created_at?->format('d M Y');
                        $package = $record->pack_name ?: $record->pack?->description;

                        return collect([$date, $package])->filter()->join(' • ');
                    })
                    ->weight('bold')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('full_name')
                    ->label('Nama Penulis')
                    ->searchable()
                    ->limit(40),

                Tables\Columns\TextColumn::make('isbn_program.program_name')
                    ->label('Program')
                    ->placeholder('-')
                    ->limit(35),

                Tables\Columns\TextColumn::make('status.status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'Menunggu Pembayaran' => 'warning',
                        'Sudah di Bayar' => 'success',
                        'Dibatalkan', 'Ditolak' => 'danger',
                        'Diproses' => 'info',
                        'Dikirim', 'Selesai' => 'success',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('amount')
                    ->label('Nominal')
                    ->formatStateUsing(fn ($state): string => 'Rp. ' . number_format((float) ($state ?? 0), 0, ',', '.'))
                    ->sortable(),
            ])
            ->paginated(false)
            ->defaultSort('created_at', 'desc');
    }
}
