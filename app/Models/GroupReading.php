<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;

class GroupReading extends Model
{
    protected $table = 'p_group_readings';
    protected $fillable = [
        'name',
        'description'
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new ProgramCategoryScope);
    }

}
