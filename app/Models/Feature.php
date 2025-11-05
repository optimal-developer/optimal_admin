<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasFactory;

    protected $fillable = [
        'feature_code',
        'feature_name',
        'description',
    ];

    public $timestamps = false; // Assuming no timestamps for this table based on the schema
}
