<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\ProgramCategoryScope;

class IbsnPrograms extends Model
{
    protected $table = 'p_isbn_programs';

    protected $fillable = [
        'slug',
        'program_name',
        'program_description',
        'program_redirect',
        'images',
        'created_by',
        'updated_by',
        'is_active',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted(): void
    {
        static::addGlobalScope(new ProgramCategoryScope);
    }

    public function scopeActive()
    {
        return $this->where('is_active', 1);
    }
    public function packages()
    {
        return $this->hasMany(Packages::class, 'isbn_program_id');
    }
    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function created_by_user()
    {
        return $this->belongsTo(User::class);
    }

    public function updated_by_user()
    {
        return $this->belongsTo(User::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
