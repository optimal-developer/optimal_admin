<?php

namespace Database\Factories;

use App\Models\Feature;
use Illuminate\Database\Eloquent\Factories\Factory;

class FeatureFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Feature::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            // Default state if needed, otherwise states below will be used
        ];
    }

    /**
     * Configure the model factory.
     *
     * @return $this
     */
    public function configure()
    {
        return $this->afterCreating(function (Feature $feature) {
            //
        });
    }

    public function eSertifikat()
    {
        return $this->state([
            'feature_code' => 'E_SERTIFIKAT',
            'feature_name' => 'E-Sertifikat HKI',
            'description' => null,
        ]);
    }

    public function prosesKerja()
    {
        return $this->state([
            'feature_code' => 'PROSES_KERJA',
            'feature_name' => 'Proses Kerja',
            'description' => null,
        ]);
    }

    public function konsultasiGratis()
    {
        return $this->state([
            'feature_code' => 'KONSULTASI_GRATIS',
            'feature_name' => 'Konsultasi Gratis',
            'description' => null,
        ]);
    }

    public function revisiDokumen()
    {
        return $this->state([
            'feature_code' => 'REVISI_DOKUMEN',
            'feature_name' => 'Revisi Dokumen',
            'description' => null,
        ]);
    }

    public function trackingStatus()
    {
        return $this->state([
            'feature_code' => 'TRACKING_STATUS',
            'feature_name' => 'Tracking Status Online',
            'description' => null,
        ]);
    }
}
