<?php

namespace App\Filament\Clusters\Overviews;

use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Support\Icons\Heroicon;
use UnitEnum;
use Filament\Pages\Enums\SubNavigationPosition;


class OverviewsCluster extends Cluster
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;
    protected static ?string $navigationLabel = 'Dashboard';
    protected static ?string $pluralLabel = 'Dashboard';
    protected static ?string $singularLabel = 'Dashboard';
    protected static ?string $slug = 'dashboard';
    protected static ?string $title = 'Dashboard';
    protected static ?string $pageTitle = 'Dashboard';
    // protected static ?int $navigationSort = 1;
    // protected static string|UnitEnum|null $navigationGroup = 'ISBN Management';
    protected static ?int $navigationGroupSort = 7;
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::End;

}
