<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Packages extends Model
{
    protected $table = 'p_pack';

    protected $guarded = ['id'];

    public $timestamps = false;

    protected $fillable = [
        'slug',
        'category_id',
        'isbn_program_id',
        'package_type_id',
        'name',
        'description',
        'price',
        'images',
        'created_by',
        'updated_by',
        'is_active',
        'is_show_address',
    ];

    public function package_type()
    {
        return $this->belongsTo(PackageType::class);
    }

    public function program()
    {
        return $this->belongsTo(IbsnPrograms::class, 'isbn_program_id', 'id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function user_created_by()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function user_updated_by()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
