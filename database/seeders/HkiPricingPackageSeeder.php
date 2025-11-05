<?php

namespace Database\Seeders;

use App\Models\HkiPricingPackage;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HkiPricingPackageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HkiPricingPackage::firstOrCreate([
            'icon' => 'ion:timer-outline',
            'name' => 'Standar',
            'description' => "Pilihan tepat untuk pendaftaran HKI dengan harga terjangkau",
            'price' => 500000,
            'duration_days' => 3,
            'is_popular' => false,
            'is_active' => true,
        ],
        [
            'icon' => 'ion:flash-outline',
            'name' => 'Express',
            'description' => "Solusi cepat untuk kebutuhan mendesak dengan layanan prioritas",
            'price' => 750000,
            'duration_days' => 1,
            'is_popular' => true,
            'is_active' => true,
        ]);
    }
}
