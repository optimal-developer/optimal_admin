<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryType extends Model
{
    protected $table = 'p_library_type';
    public $fillable = [
        'name',
        'description',
        'is_active',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
    public function scopeInactive($query)
    {
        return $query->where('is_active', 0);
    }
}
