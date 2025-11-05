<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageFeature extends Model
{
    use HasFactory;

    protected $table = 'package_features';

    protected $fillable = [
        'package_id',
        'feature_id',
        'feature_value',
    ];

    public $timestamps = false;
}
