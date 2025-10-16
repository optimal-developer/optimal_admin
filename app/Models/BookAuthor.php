<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookAuthor extends Model
{
    protected $table = 'book_authors';

    protected $fillable = [
        'book_id',
        'user_writter_id',
        'role_writter_id',
    ];
}
