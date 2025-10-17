<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Pages;

use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\IsbnProgramTransactionResource;
use App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Widgets\ProgramOverview;
use App\Models\IbsnPrograms;
use Filament\Actions\CreateAction;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Component;
use Illuminate\Database\Eloquent\Builder;
use Filament\Support\Icons\Heroicon;

class ListIsbnProgramTransactions extends ListRecords
{
    protected static string $resource = IsbnProgramTransactionResource::class;
    protected static ?string $title = 'Overviews';
    protected static ?string $pageTitle = 'Overviews';


    // protected function getHeaderActions(): array
    // {

    //     return [
    //         CreateAction::make()
    //         ->label('Tambah Transaksi')
    //         ->url('/admin/isbn-program-transactions/create?key=' . $this->activeTab)
    //         ->icon(Heroicon::Plus)
    //         ->color('primary')
    //         ->mutateFormDataUsing(function (array $data): array {
    //             if ($this->activeTab !== 'all' && $this->activeTab !== null) {
    //                 // $this->activeTab akan berisi 'slug' dari program
    //                 // Cari program berdasarkan slug yang aktif
    //                 $program = IbsnPrograms::where('slug', $this->activeTab)->first();

    //                 // Jika program ditemukan, isi field 'isbn_program_id' pada form
    //                 if ($program) {
    //                     $data['isbn_program_id'] = $program->id;
    //                 }
    //             }

    //             return $data;
    //         }),
    //     ];
    // }

    // public function getTabs(): array
    // {
    //     $tabs = [
    //         'all' => Tab::make('Semua Transaksi'),
    //     ];

    //     $programs = IbsnPrograms::all();

    //     foreach ($programs as $program) {
    //         $tabs[$program->slug] = Tab::make($program->program_name)
    //         ->badgeIcon(Heroicon::BookOpen)
    //             ->modifyQueryUsing(fn (Builder $query) => $query->where('isbn_program_id', $program->id))
    //             ->badgeIcon(Heroicon::BookOpen);
    //     }

    //     return $tabs;
    // }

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

    public function getTableQuery(): Builder
    {
        return parent::table($this->table)->orderBy('created_at', 'desc');
    }
}
