<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnProgramAuthor extends Model
{
    protected $table = 'p_isbn_program_author';
    protected $guarded = [];
    public $timestamps = false;
    protected $fillable = [
        'id',
        'slug',
        'full_name',
        'phone_number',
        'institution',
        'major',
        'created_by',
        'updated_by',
        'is_active',
    ];

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function major()
    {
        return $this->belongsTo(Major::class);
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
