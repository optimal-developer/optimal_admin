<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageType extends Model
{
    protected $table = 'p_package_types';
    protected $fillable = [
        'id',
        'slug',
        'category_id',
        'member_total',
        'name',
        'description',
        'is_active',
    ];

    public function packages()
    {
        return $this->hasMany(Packages::class);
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
