<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookEditor extends Model
{
    protected $table = 'p_book_editors';
    protected $primary = 'id';
    protected $fillable = [
        'slug',
        'book_id',
        'role_writter_id',
        'user_writter_id',
        'created_by',
        'is_active',
    ];



    public function role_writter()
    {
        return $this->belongsTo(RoleWritter::class);
    }

    public function user_writter()
    {
        return $this->belongsTo(BookWritter::class);
    }

    public function books()
    {
        return $this->hasMany(Book::class, 'editor');
    }
    public function created_by_user()
    {
        return $this->belongsTo(User::class);
    }
    public function updated_by_user()
    {
        return $this->belongsTo(User::class);
    }
}
