<?php

namespace App\Filament\Clusters\Overviews\Resources\IsbnTopics;

use App\Filament\Clusters\Overviews\OverviewsCluster;
use App\Filament\Clusters\Overviews\Resources\IsbnTopics\Pages\CreateIsbnTopic;
use App\Filament\Clusters\Overviews\Resources\IsbnTopics\Pages\EditIsbnTopic;
use App\Filament\Clusters\Overviews\Resources\IsbnTopics\Pages\ListIsbnTopics;
use App\Filament\Clusters\Overviews\Resources\IsbnTopics\Schemas\IsbnTopicForm;
use App\Filament\Clusters\Overviews\Resources\IsbnTopics\Tables\IsbnTopicsTable;
use App\Models\IsbnTopic;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class IsbnTopicResource extends BaseResource
{
    protected static ?string $model = IsbnTopic::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $cluster = OverviewsCluster::class;

    protected static ?string $recordTitleAttribute = 'Topik';

    protected static ?string $pluralLabel = 'Topik ISBN';
    protected static ?string $singularLabel = 'Topik ISBN';
    protected static ?string $slug = 'isbn-topics';


    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Topik ISBN';
    protected static ?string $pageTitle = 'Topik ISBN';
    protected static ?string $navigationLabel = 'Topik ISBN';

    public static function form(Schema $schema): Schema
    {
        return IsbnTopicForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return IsbnTopicsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListIsbnTopics::route('/'),
            'create' => CreateIsbnTopic::route('/create'),
            'edit' => EditIsbnTopic::route('/{record}/edit'),
        ];
    }
}
