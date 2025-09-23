<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IsbnProgramIndependentWritter extends Model
{
    protected $table = 'p_isbn_program_independent_writters';
    protected $guarded = [];
    public $timestamps = false;

    public function pack()
    {
        return $this->belongsTo(Packages::class);
    }
    public function isbn_program()
    {
        return $this->belongsTo(IbsnPrograms::class);
    }

    public function members()
    {
        return $this->hasMany(Member::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
    public function transactions()
    {
        return $this->morphMany(IsbnProgramIndependentWritter::class, 'transactionable');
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
