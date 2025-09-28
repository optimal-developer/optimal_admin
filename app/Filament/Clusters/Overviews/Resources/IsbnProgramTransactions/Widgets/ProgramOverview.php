<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\IbsnPrograms;
use App\Models\IsbnProgramTransaction;

class ProgramOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Semua Pembayaran', IsbnProgramTransaction::count()),
            Stat::make('Menunggu Pembayaran', IsbnProgramTransaction::where('status', 'Pending')->count()),
            Stat::make('Sudah di Bayar', IsbnProgramTransaction::where('status', 'Paid')->count()),
            Stat::make('Dibatalkan', IsbnProgramTransaction::where('status', 'Cancelled')->count()),
            Stat::make('Ditolak', IsbnProgramTransaction::where('status', 'Rejected')->count()),
            Stat::make('Diproses', IsbnProgramTransaction::where('status', 'Processing')->count()),
            Stat::make('Dikirim', IsbnProgramTransaction::where('status', 'Shipped')->count()),
            Stat::make('Selesai', IsbnProgramTransaction::where('status', 'Completed')->count()),
        ];
    }
}
