<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class ProgramCategoryScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // try {
        //     if (Auth::check()) {
        //         $user = Auth::user();
        //         // Check if user is not superadmin and the program_category property exists and is not null
        //         if (!$user->hasRole('superadmin') && !empty($user->program_category)) {
        //             // Assumes the table for the model has a 'program_category' column.
        //             // You might need to change 'program_category' to the actual column name, e.g., 'program_category_id'
        //             $builder->where('program_category', $user->program_category);
        //         }
        //     }
        // } catch (\Exception $e) {
        //     // If any error occurs (e.g., roles not set up), just bypass the scope to prevent crashing.
        //     // Optionally log the error for debugging.
        //     // \Illuminate\Support\Facades\Log::error("ProgramCategoryScope Error: " . $e->getMessage());
        // }
    }
}
