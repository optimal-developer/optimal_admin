<?php

namespace Database\Factories;

use App\Models\PackageFeature;
use Illuminate\Database\Eloquent\Factories\Factory;

class PackageFeatureFactory extends Factory
{
    protected $model = PackageFeature::class;

    public function definition()
    {
        return [
            // This factory will be used with specific data,
            // so a generic definition is not very useful.
            'package_id' => \App\Models\HkiPricingPackage::factory(),
            'feature_id' => \App\Models\Feature::factory(),
            'feature_value' => $this->faker->word,
        ];
    }
}
