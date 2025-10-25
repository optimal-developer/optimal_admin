<?php

namespace App\Filament\Resources\IsbnTopics;

use App\Filament\Clusters\Overviews\OverviewsCluster;
use App\Filament\Resources\IsbnTopics\Pages\CreateIsbnTopic;
use App\Filament\Resources\IsbnTopics\Pages\EditIsbnTopic;
use App\Filament\Resources\IsbnTopics\Pages\ListIsbnTopics;
use App\Filament\Resources\IsbnTopics\Schemas\IsbnTopicForm;
use App\Filament\Resources\IsbnTopics\Tables\IsbnTopicsTable;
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
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    protected static ?string $recordTitleAttribute = 'topic_name';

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
