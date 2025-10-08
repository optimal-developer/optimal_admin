<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnBook extends Model
{
    protected $table = 'p_isbn_books';
    protected $fillable = [
        'major_id',
        'title',
        'created_by',
        'updated_by',
        'is_active'
    ];

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function isbn_book()
    {
        return $this->belongsTo(IsbnBook::class);
    }

    public function isbn_topics()
    {
        return $this->belongsToMany(IsbnTopic::class);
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
