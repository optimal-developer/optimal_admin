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
    protected static ?string $navigationLabel = 'Overviews';
    protected static ?string $pluralLabel = 'Overviews';
    protected static ?string $singularLabel = 'Overview';
    protected static ?string $slug = 'overviews';
    protected static ?string $title = 'Overviews';
    protected static ?string $pageTitle = 'Overviews';
    // protected static ?int $navigationSort = 1;
    // protected static string|UnitEnum|null $navigationGroup = 'ISBN Management';
    protected static ?int $navigationGroupSort = 7;
    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::End;

}
