<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookCategories extends Model
{
    protected $table = 'p_book_categories';
    protected $softDeletes = true;
    protected $dates = ['deleted_at'];
    protected $primary = 'id';
    protected $fillable = [
        'slug',
        'category',
        'description',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function books()
    {
        return $this->hasMany(Book::class, 'category');
    }

}
