<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\IsbnProgramTransactionResource;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets\ProgramOverview;
use App\Models\IbsnPrograms;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class ListIsbnProgramTransactions extends ListRecords
{
    protected static string $resource = IsbnProgramTransactionResource::class;

    protected static ?string $title = 'Dashboard';

    protected static ?string $pageTitle = 'Dashboard';

    protected function getHeaderWidgets(): array
    {
        return [
            ProgramOverview::class,
        ];
    }

    public function getTableRecordsPerPage(): int|string|null
    {
        return 10;
    }
}
