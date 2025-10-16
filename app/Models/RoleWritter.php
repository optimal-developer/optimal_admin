<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoleWritter extends Model
{
    protected $table = 'p_role_writter';
    protected $guarded = [];
    protected $hidden = ['created_at', 'updated_at'];
    protected $fillable = [
        'role',
        'description',
    ];
}
