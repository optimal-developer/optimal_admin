<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HkiStatus extends Model
{
    protected $table = 'hki_statuses';

    protected $fillable = [
        'name',
        'description',
    ];
}
