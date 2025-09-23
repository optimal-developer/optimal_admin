<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookPublisher extends Model
{
    protected $table = 'p_book_publishers';

    protected $softDeletes = true;

    protected $dates = ['deleted_at'];

    protected $primary = 'id';

    protected $fillable = [
        'slug',
        'name',
        'address',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function books()
    {
        return $this->hasMany(Book::class, 'publisher');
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
