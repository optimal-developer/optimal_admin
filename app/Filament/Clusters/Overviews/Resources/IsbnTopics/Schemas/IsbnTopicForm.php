<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnTopics\Schemas;

use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Ramsey\Uuid\Uuid;

class IsbnTopicForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('slug')->default(Uuid::uuid4()->toString())
                    ->required(),
                Select::make('isbn_book_id')
                    ->label('Buku ISBN')
                    ->placeholder('Pilih Buku ISBN')
                    ->options(\App\Models\IsbnBook::all()->pluck('title', 'id'))
                    ->required(),
                TextInput::make('topic_name')->label('Topik')
                    ->required(),
                Hidden::make('created_by')->default(auth('web')->user()->id)
                    ->required(),
                Hidden::make('updated_by')->default(auth('web')->user()->id),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
