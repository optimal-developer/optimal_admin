<?php

namespace App\Filament\Pages;

use App\Models\IsbnProgramTransaction;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Torgodly\Html2Media\Actions\Html2MediaAction;

class InvoicePage extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::Square3Stack3d;

    protected string $view = 'filament.pages.invoice-page';

    protected static bool $shouldRegisterNavigation = false;

    public IsbnProgramTransaction $record;

    protected static ?string $title = 'Invoice';

    protected static ?string $slug = 'invoice/{record}';

    public function mount($record): void
    {
        $this->record = $record->load('transactionable');
    }

    protected function getHeaderActions(): array
    {
        return [
            Html2MediaAction::make('print')
                ->pageBreakMode('section', ['css', 'legacy'])
                ->print(true)
                ->orientation('portrait')
                ->format('a6')
                ->margins(6, 5, 6, 5)
                ->label('Print')
                ->icon('heroicon-o-printer')
                ->requiresConfirmation()
                ->content(function () {
                    return view('filament.modals.invoice-detail', ['record' => $this->record]);
                }),
        ];
    }
}
