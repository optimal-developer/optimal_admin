<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets;

use App\Models\IsbnProgramTransaction;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SalesOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $excludedStatusIds = [2,5,6,7];

        $totalSales = IsbnProgramTransaction::query()
            ->whereIn('status_id', $excludedStatusIds)
            ->sum('amount');

        // You can add more stats here, e.g., weekly sales, monthly sales, etc.
        // For simplicity, I'm just adding total sales for now.

        return [
            Stat::make('Total Pendapatan', 'Rp. ' . number_format($totalSales, 0, ',', '.'))
                ->description('Total pendapatan')
                ->color('success'),
        ];
    }
}
