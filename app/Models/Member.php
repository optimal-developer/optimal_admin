<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{

    protected $table = 'p_members';

    protected $fillable = [
        'slug',
        'full_name',
        'phone_number',
        'password',
        'institution',
        'major',
        'position',
        'is_active',
    ];


    public function institution()
    {
        return $this->belongsTo(Institution::class, 'id');
    }

    public function major()
    {
        return $this->belongsTo(Major::class, 'id');
    }

    public function getAuthIdentifierName()
    {
        return 'slug';
    }
}
