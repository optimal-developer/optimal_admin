<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnMedia extends Model
{
    protected $table = 'p_isbn_media';
    protected $fillable = [
        'name',
        'description',
    ];
}
