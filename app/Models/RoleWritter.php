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

    public function book_authors()
    {
        return $this->hasMany(BookAuthor::class, 'role_writter_id');
    }

    public function book_writters()
    {
        return $this->hasMany(BookWritter::class, 'role_writter_id');
    }
}
