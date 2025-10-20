<?php

namespace App\Filament;

use Filament\Resources\Resource;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class BaseResource extends Resource
{
    /**
     * Get the name of the model for the permission string.
     */
    protected static function getPermissionName(): string
    {
        // Example: App\Models\Book -> Book
        return Str::of(static::getModel())->afterLast('\\')->toString();
    }

    /**
     * Controls visibility in the sidebar.
     */
    public static function canViewAny(): bool
    {
        return auth('web')->user()->can('view_any ' . static::getPermissionName());
    }

    /**
     * Controls access to the view page.
     */
    public static function canView(Model $record): bool
    {
        return auth('web')->user()->can('view ' . static::getPermissionName());
    }

    /**
     * Controls access to the create page.
     */
    public static function canCreate(): bool
    {
        return auth('web')->user()->can('create ' . static::getPermissionName());
    }

    /**
     * Controls access to the edit page.
     */
    public static function canEdit(Model $record): bool
    {
        return auth('web')->user()->can('update ' . static::getPermissionName());
    }

    public static function canDelete(Model $record): bool
    {
        return auth('web')->user()->can('delete ' . static::getPermissionName());
    }
}
