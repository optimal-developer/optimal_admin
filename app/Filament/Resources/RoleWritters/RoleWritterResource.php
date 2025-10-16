<?php

namespace App\Filament\Resources\RoleWritters;

use App\Filament\Resources\RoleWritters\Pages\CreateRoleWritter;
use App\Filament\Resources\RoleWritters\Pages\EditRoleWritter;
use App\Filament\Resources\RoleWritters\Pages\ListRoleWritters;
use App\Filament\Resources\RoleWritters\Schemas\RoleWritterForm;
use App\Filament\Resources\RoleWritters\Tables\RoleWrittersTable;
use App\Models\RoleWritter;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class RoleWritterResource extends Resource
{
    protected static ?string $model = RoleWritter::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Peran Penulis';

    public static function form(Schema $schema): Schema
    {
        return RoleWritterForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RoleWrittersTable::configure($table);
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
            'index' => ListRoleWritters::route('/'),
            'create' => CreateRoleWritter::route('/create'),
            'edit' => EditRoleWritter::route('/{record}/edit'),
        ];
    }
}
