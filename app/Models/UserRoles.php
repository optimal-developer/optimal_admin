<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRoles extends Model
{
    protected $table = 'user_roles';
    protected $fillable = [
        'slug',
        'name',
        'description',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
