<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HkiPricingPackage extends Model
{
    use HasFactory;

    protected $table = 'hki_pricing_packages';

    protected $fillable = [
        'icon',
        'color',
        'name',
        'description',
        'price',
        'duration_days',
        'is_popular',
        'is_active',
    ];

    public function features()
    {
        return $this->belongsToMany(Feature::class, 'package_features', 'package_id', 'feature_id')
                    ->withPivot('feature_value');
    }
}
