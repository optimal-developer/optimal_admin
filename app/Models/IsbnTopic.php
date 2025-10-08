<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnTopic extends Model
{
    protected $table = 'p_isbn_topics';
    protected $fillable = [
        'slug',
        'isbn_book_id',
        'topic_name',
        'description',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', 0);
    }

    public function isbn_book_reference()
    {
        return $this->belongsToMany(IsbnProgramBookReference::class);
    }

    public function isbn_text_book()
    {
        return $this->belongsToMany(IsbnTextBook::class);
    }
    public function isbn_chapter_book()
    {
        return $this->belongsToMany(IsbnChapterBook::class);
    }


    public function isbn_book()
    {
        return $this->belongsTo(IsbnBook::class);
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
