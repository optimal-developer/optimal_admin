<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookEditor extends Model
{
    protected $table = 'p_book_editors';
    protected $softDeletes = true;
    protected $dates = ['deleted_at'];
    protected $primary = 'id';

    public function institution()
    {
        return $this->belongsTo(Institution::class, 'institution');
    }

    public function major()
    {
        return $this->belongsTo(Major::class, 'major');
    }

    public function books()
    {
        return $this->hasMany(Book::class, 'editor');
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
