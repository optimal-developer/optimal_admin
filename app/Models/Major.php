<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    protected $table = 'p_majors';
    protected $fillable = [
        'slug',
        'institution_id',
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


}
