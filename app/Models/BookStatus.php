<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookStatus extends Model
{
    protected $table = 'p_book_statuses';
    protected $softDeletes = true;
    protected $dates = ['deleted_at'];
    protected $primary = 'id';
    protected $fillable = [
        'slug',
        'name',
        'description',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function book()
    {
        return $this->hasMany(Book::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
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
