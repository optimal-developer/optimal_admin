<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\IsbnProgramTransaction;

class ProgramOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Semua Pembayaran', IsbnProgramTransaction::count()),
            Stat::make('Menunggu Pembayaran', IsbnProgramTransaction::where('status_id', '1')->count()),
            Stat::make('Sudah di Bayar', IsbnProgramTransaction::where('status_id', '2')->count()),
            Stat::make('Dibatalkan', IsbnProgramTransaction::where('status_id', '3')->count()),
            Stat::make('Ditolak', IsbnProgramTransaction::where('status_id', '4')->count()),
            Stat::make('Diproses', IsbnProgramTransaction::where('status_id', '5')->count()),
            Stat::make('Dikirim', IsbnProgramTransaction::where('status_id', '6')->count()),
            Stat::make('Selesai', IsbnProgramTransaction::where('status_id', '7')->count()),
        ];
    }
}
