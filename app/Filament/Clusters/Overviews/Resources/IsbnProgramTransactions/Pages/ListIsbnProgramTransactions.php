<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\IsbnProgramTransactionResource;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets\ProgramOverview;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets\SalesChart;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets\SalesOverview;
use App\Models\IsbnProgramTransaction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;

use Livewire\Attributes\On;

class ListIsbnProgramTransactions extends ListRecords
{
    protected static string $resource = IsbnProgramTransactionResource::class;

    protected static ?string $title = 'Dashboard';

    protected static ?string $pageTitle = 'Dashboard';

    public ?string $activeStatusId = null;

    #[On('updateIsbnTableFilter')]
    public function filterTransactions(array $data = [])
    {
        $this->activeStatusId = $data['status_id'] ?? null;
        $this->resetPage();
    }



    #[On('tableUpdated')]
    public function refreshTable()
    {
        $this->resetPage();
    }

    protected function getTableQuery(): Builder
    {
        if ($this->activeStatusId) {
            return IsbnProgramTransaction::query()->where('status_id', $this->activeStatusId);
        }
        return IsbnProgramTransaction::query();
    }

    protected function getHeaderWidgets(): array
    {
        return [
            ProgramOverview::class,
            SalesOverview::class,
            SalesChart::class,

        ];
    }

    public function getTableRecordsPerPage(): int|string|null
    {
        return 10;
    }

}
