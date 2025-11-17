<?php

namespace App\Filament\Resources\RoleWriters;

use App\Filament\Resources\RoleWriters\Pages\CreateRoleWriter;
use App\Filament\Resources\RoleWriters\Pages\EditRoleWriter;
use App\Filament\Resources\RoleWriters\Pages\ListRoleWriters;
use App\Filament\Resources\RoleWriters\Schemas\RoleWriterForm;
use App\Filament\Resources\RoleWriters\Tables\RoleWritersTable;
use App\Models\RoleWriter;
use BackedEnum;
use App\Filament\BaseResource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RoleWriterResource extends BaseResource
{
    protected static ?string $model = RoleWriter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'role';
    protected static ?string $navigationLabel = 'Peran Penulis';
    protected static ?string $pluralLabel = 'Peran Penulis';
    protected static string | \UnitEnum | null $navigationGroup = 'Master Data Management';

    public static function form(Schema $schema): Schema
    {
        return RoleWriterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoleWritersTable::configure($table);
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
            'index' => ListRoleWriters::route('/'),
            'create' => CreateRoleWriter::route('/create'),
            'edit' => EditRoleWriter::route('/{record}/edit'),
        ];
    }
}
