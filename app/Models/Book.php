<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'p_books';
    protected $softDeletes = true;
    protected $dates = ['deleted_at'];
    protected $primary = 'id';
    protected $fillable = [
        'title',
        'author',
        'editor',
        'publisher',
        'isbn',
        'edition',
        'publication_date',
        'price',
        'image',
        'category',
        'metadata',
        'description',
        'created_by',
        'updated_by',
        'is_active',
        'status',
    ];

    public function status()
    {
        return $this->belongsTo(BookStatus::class, 'status');
    }
    public function category()
    {
        return $this->belongsTo(BookCategories::class, 'category');
    }
    public function author()
    {
        return $this->belongsTo(BookWritter::class, 'author');
    }
    public function editor()
    {
        return $this->belongsTo(BookEditor::class, 'editor');
    }
    public function publisher()
    {
        return $this->belongsTo(BookPublisher::class, 'publisher');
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
