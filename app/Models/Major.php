<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    protected $table = 'p_majors';

    protected $fillable = [
        'slug',
        'major_name',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function members()
    {
        return $this->hasMany(Member::class, 'major');
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function isbn_program_transactions()
    {
        return $this->hasMany(IsbnProgramTransaction::class);
    }

    public function isbn_programs()
    {
        return $this->hasMany(IbsnPrograms::class);
    }

    public function created_by_user()
    {
        return $this->belongsTo(User::class);
    }

    public function updated_by_user()
    {
        return $this->belongsTo(User::class);
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
