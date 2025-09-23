<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnChapterBook extends Model
{
    protected $table = 'p_isbn_program_chapter_books';
    protected $fillable = [
        'id',
        'slug',
        'isbn_program_id',
        'pack_id',
        'full_name',
        'phone_number',
        'major',
        'book_title_id',
        'book_topics_id',
        'address',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
    public function isbn_program()
    {
        return $this->belongsTo(IbsnPrograms::class);
    }
    public function pack()
    {
        return $this->belongsTo(Packages::class);
    }
    public function major()
    {
        return $this->belongsTo(Major::class);
    }
    public function book_title()
    {
        return $this->belongsTo(IsbnBook::class);
    }
    public function book_topics()
    {
        return $this->belongsTo(IsbnTopic::class);
    }
    public function transactions()
    {
        return $this->morphMany(IsbnChapterBook::class, 'transactionable');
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
