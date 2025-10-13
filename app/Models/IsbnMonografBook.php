<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnMonografBook extends Model
{
    protected $table = 'p_isbn_program_monograf_books';
    protected $guarded = [];
    public $timestamps = false;
    protected $fillable = [
        'id',
        'slug',
        'isbn_program_id',
        'title',
        'head_author_name',
        'head_author_phone_number',
        'author',
        'institution_id',
        'major_id',
        'location',
        'address',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function author()
    {
        return $this->belongsTo(IsbnProgramAuthor::class);
    }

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

    public function transactions()
    {
        return $this->morphMany(IsbnMonografBook::class, 'transactionable');
    }
}
