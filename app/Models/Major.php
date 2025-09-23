<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    protected $table = 'p_majors';
    protected $fillable = [
        'slug',
        'major_name',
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


}
