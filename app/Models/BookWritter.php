<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookWritter extends Model
{
    protected $table = 'p_book_writters';
    protected $softDeletes = true;
    protected $dates = ['deleted_at'];
    protected $primary = 'id';
    protected $fillable = [
        'slug',
        'name',
        'role_writter_id',
        'profession',
        'institution',
        'major',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
    }

    public function books()
    {
        return $this->hasMany(Book::class, 'author');
    }
    public function book_authors()
    {
        return $this->hasMany(BookAuthor::class, 'user_writter_id');
    }

    public function role_writer()
    {
        return $this->belongsTo(RoleWritter::class, 'role_writter_id');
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
