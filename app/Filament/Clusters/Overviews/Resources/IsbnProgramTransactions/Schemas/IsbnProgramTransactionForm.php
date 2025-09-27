<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnProgramTransactions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;

class IsbnProgramTransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        $programSlug = request()->query('key');
        return $schema
            ->components([
                Select::make('isbn_program_id')->options(\App\Models\IbsnPrograms::all()->pluck('program_name', 'id'))
                    ->required(),
                TextInput::make('member_id')
                    ->required()
                    ->numeric(),
                TextInput::make('pack_id')
                    ->required()
                    ->numeric(),
                TextInput::make('payment_method_id')
                    ->required()
                    ->numeric(),
                TextInput::make('amount')
                    ->required()
                    ->numeric(),
                TextInput::make('transactionable_type')
                    ->required(),
                TextInput::make('transactionable_id')
                    ->required()
                    ->numeric(),
            ]);
    }
}
