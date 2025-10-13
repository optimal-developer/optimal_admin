<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnProgramBookReference extends Model
{
    protected $table = 'p_isbn_program_book_references';
    protected $guarded = [];
    public $timestamps = false;
    protected $fillable = [
        'id',
        'slug',
        'isbn_program_id',
        'full_name',
        'phone_number',
        'major_id',
        'book_title_id',
        'book_topics_id',
        'address',
        'created_by',
        'updated_by',
        'is_active',

    ];


    public function program()
    {
        return $this->belongsTo(IbsnPrograms::class);
    }

    public function book()
    {
        return $this->belongsTo(IsbnBook::class);
    }

    public function book_title()
    {
        return $this->belongsTo(IsbnBook::class);
    }

    public function transactions()
    {
        return $this->morphMany(IsbnProgramBookReference::class, 'transactionable');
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
