<?php

namespace App\Filament\Resources\Menus\Schemas;

use Filament\Facades\Filament;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MenuForm
{
    /**
     * Helper function to get all registrable navigation targets.
     */
    private static function getNavigationTargets(): array
    {
        $targets = [];
        $panel = Filament::getPanel('admin');
        $clusteredResources = [];

        // First, find all resources and group them by cluster
        foreach ($panel->getResources() as $resource) {
            $clusterClass = $resource::getCluster();
            if ($clusterClass !== null) {
                if (! isset($clusteredResources[$clusterClass])) {
                    $clusteredResources[$clusterClass] = [];
                }
                $clusteredResources[$clusterClass][] = $resource;
            } else {
                // This is a standalone resource
                $targets[$resource] = $resource::getNavigationLabel();
            }
        }

        // Now, build the labels for the clustered resources
        foreach ($clusteredResources as $clusterClass => $resources) {
            $clusterLabel = $clusterClass::getNavigationLabel();
            foreach ($resources as $resource) {
                $targets[$resource] = $clusterLabel.' / '.$resource::getNavigationLabel();
            }
        }

        return $targets;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('navigation_target')
                    ->label('Auto-fill from Resource or Cluster')
                    ->options(self::getNavigationTargets())
                    ->live()
                    ->afterStateUpdated(function ($state, $set) {
                        if (! class_exists($state) || ! is_subclass_of($state, \Filament\Resources\Resource::class)) {
                            return;
                        }

                        $set('name', $state::getNavigationLabel());
                        $set('route', $state::getUrl('index'));

                        $icon = $state::getNavigationIcon();
                        $iconString = null;

                        if ($icon instanceof \Filament\Support\Icons\Heroicon) {
                            // It's an enum, build the full alias
                            $iconString = 'heroicon-' . $icon->value;
                        } elseif (is_string($icon)) {
                            // It's a string, normalize it
                            if (str_starts_with($icon, 'heroicon-')) {
                                // Already a full alias, do nothing
                                $iconString = $icon;
                            } else {
                                // It's a partial alias like 'o-user' or just 'user'.
                                // Strip any existing style prefixes to be safe.
                                $baseName = $icon;
                                if (str_starts_with($baseName, 'o-') || str_starts_with($baseName, 's-')) {
                                    $baseName = substr($baseName, 2);
                                }
                                // Assume outlined style as a default
                                $iconString = 'heroicon-o-' . $baseName;
                            }
                        }

                        $set('icon', $iconString);
                    })
                    ->afterStateHydrated(function ($state, $set, ?\Illuminate\Database\Eloquent\Model $record) {
                        if ($record === null) {
                            return;
                        }
                        $currentRoute = $record->route;
                        if (empty($currentRoute)) {
                            return;
                        }
                        $targets = self::getNavigationTargets();
                        $targetClasses = array_keys($targets);
                        foreach ($targetClasses as $class) {
                            if (! class_exists($class) || ! is_subclass_of($class, \Filament\Resources\Resource::class)) {
                                continue;
                            }
                            if ($currentRoute === $class::getUrl('index')) {
                                $set('navigation_target', $class);
                                break;
                            }
                        }
                    })
                    ->placeholder('Select an item to auto-fill fields')
                    ->columnSpanFull(),

                TextInput::make('name')
                    ->label('Menu Name')
                    ->required(),

                TextInput::make('route')
                    ->required(),

                TextInput::make('icon')
                    ->helperText('e.g., heroicon-o-home'),

                Select::make('parent_id')
                    ->label('Parent Menu')
                    ->relationship('parent', 'name')
                    ->searchable()
                    ->placeholder('No Parent'),

                TextInput::make('order')
                    ->required()
                    ->numeric()
                    ->default(0),

                CheckboxList::make('roles')
                    ->relationship('roles', 'name')
                    ->searchable()
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
