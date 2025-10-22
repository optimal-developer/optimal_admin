<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\IsbnProgramTransaction;

use Livewire\Attributes\On;

class ProgramOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = '10s';

    public ?string $activeStatusId = null;

    #[On('updateIsbnTableFilter')]
    public function onFilterUpdate(array $data = [])
    {
        $this->activeStatusId = $data['status_id'] ?? null;
    }

    protected function getStats(): array
    {
        $stats = [];

        // Base attributes for all cards
        $baseAttributes = [
            'style' => 'cursor: pointer;',
        ];

        // Attributes for the "Semua Pembayaran" card
        $allPaymentsAttributes = $baseAttributes + ['wire:click' => "filterByStatus(null)"];
        if (is_null($this->activeStatusId)) {
            $allPaymentsAttributes['class'] = 'active';
        }

        $stats[] = Stat::make('Semua', IsbnProgramTransaction::count())
            ->description('Semua Transaksi')
            ->color($this->activeStatusId == null ? 'text-white' : 'primary')
            ->extraAttributes($allPaymentsAttributes);

        $statuses = \App\Models\IsbnTransactionStatus::all();

        foreach ($statuses as $status) {
            if (is_null($status->status)) {
                continue;
            }

            // Attributes for status cards
            $statusAttributes = $baseAttributes + ['wire:click' => "filterByStatus({$status->id})"];
            if ($this->activeStatusId == $status->id) {
                $statusAttributes['class'] = 'active';
            }

            $count = IsbnProgramTransaction::where('status_id', $status->id)->count();
            $stats[] = Stat::make($status->status, $count)
                ->description($status->description)
                ->extraAttributes($statusAttributes);
        }

        return $stats;
    }

    public function filterByStatus(?string $statusId)
    {
        $this->activeStatusId = $statusId;
        $this->dispatch('updateIsbnTableFilter', ['status_id' => $statusId]);
    }
}
