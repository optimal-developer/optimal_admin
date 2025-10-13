<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageCategory extends Model
{
    protected $table = 'p_package_category';
    protected $guarded = [];
    public $timestamps = true;
    protected $fillable = [
        'id',
        'slug',
        'name',
        'description',
        'is_active',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }
    public function packages()
    {
        return $this->hasMany(Packages::class);
    }
}
