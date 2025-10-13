<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnProgramAuthor extends Model
{
    protected $table = 'p_isbn_program_authors';
    protected $guarded = [];
    public $timestamps = false;
    protected $fillable = [
        'id',
        'slug',
        'isbn_program_monograf_books_id',
        'author_name',
        'author_phone_number',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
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
