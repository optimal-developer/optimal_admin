<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use App\Models\IsbnProgramTransaction;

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
        //
    }

}
