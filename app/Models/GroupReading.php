<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupReading extends Model
{
    protected $table = 'p_group_readings';
    protected $fillable = [
        'name',
        'description'
    ];


}
