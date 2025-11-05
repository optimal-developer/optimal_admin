<?php

namespace Database\Factories;

use App\Models\HkiPricingPackage;
use Illuminate\Database\Eloquent\Factories\Factory;

class HkiPricingPackageFactory extends Factory
{
    protected $model = HkiPricingPackage::class;

    public function definition()
    {
        return [
            'icon' => 'ion:document-text-outline', // Default icon
            'name' => $this->faker->word,
            'description' => $this->faker->sentence,
            'price' => $this->faker->numberBetween(100000, 1000000),
            'duration_days' => $this->faker->numberBetween(1, 30),
            'is_popular' => false,
            'is_active' => true,
        ];
    }

    public function standar()
    {
        return $this->state([
            'icon' => 'ion:timer-outline',
            'name' => 'Standar',
            'price' => 500000,
            'duration_days' => 3,
            'is_popular' => true,
        ]);
    }

    public function express()
    {
        return $this->state([
            'icon' => 'ion:flash-outline',
            'name' => 'Express',
            'price' => 750000,
            'duration_days' => 1,
            'is_popular' => false,
        ]);
    }
}
