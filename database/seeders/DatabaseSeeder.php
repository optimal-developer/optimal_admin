<?php

namespace Database\Seeders;

use App\Models\Feature;
use App\Models\HkiPricingPackage;
use App\Models\HkiStatus;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // $this->call(RolesAndPermissionsSeeder::class);
        $statuses = [
            [
                'slug' => 'DRAFT',
                'status' => 'Draft',
                'description' => "Registrasi belum selesai",
            ],
            [
                'slug' => 'PENDING_PAYMENT',
                'status' => 'Pending Payment',
                'description' => "Pembayaran belum selesai",
            ],
            [
                'slug' => 'IN_PROGRESS',
                'status' => 'In Progress',
                'description' => "Pembayaran sudah selesai, sedang dalam proses verifikasi",
            ],
            [
                'slug' => 'COMPLETED',
                'status' => 'Completed',
                'description' => "Registrasi sudah selesai",
            ],
            [
                'slug' => 'CANCELLED',
                'status' => 'Cancelled',
                'description' => "Registrasi dibatalkan",
            ],
        ];

        foreach ($statuses as $status) {
            HkiStatus::updateOrCreate(['slug' => $status['slug']], $status);
        }
        // $standarPackage = $this->call(HkiPricingPackageSeeder::class);
        // --- Seed Features ---
        // Using updateOrCreate to avoid duplicates on re-seeding
        $eSertifikat = Feature::updateOrCreate(['feature_code' => 'E_SERTIFIKAT'], ['feature_name' => 'E-Sertifikat HKI']);
        $prosesKerja = Feature::updateOrCreate(['feature_code' => 'PROSES_KERJA'], ['feature_name' => 'Proses Kerja']);
        $konsultasiGratis = Feature::updateOrCreate(['feature_code' => 'KONSULTASI_GRATIS'], ['feature_name' => 'Konsultasi Gratis']);
        $revisiDokumen = Feature::updateOrCreate(['feature_code' => 'REVISI_DOKUMEN'], ['feature_name' => 'Revisi Dokumen']);
        $trackingStatus = Feature::updateOrCreate(['feature_code' => 'TRACKING_STATUS'], ['feature_name' => 'Tracking Status Online']);
        $priorityProcess = Feature::updateOrCreate(['feature_code' => 'PRIORITY_PROCESS'], ['feature_name' => 'Prioritas Proses']);
        $whatsappPriority = Feature::updateOrCreate(['feature_code' => 'WHATSAPP_SUPPORT'], ['feature_name' => 'Whatsapp Priority Support']);


        // // --- Seed HKI Pricing Packages & Features ---

        // 1. Standar Package
        $standarPackage = HkiPricingPackage::updateOrCreate(
            ['name' => 'Standar'], // Find by name
            [
                'icon' => 'ion:timer-outline',
                'color' => 'blue',
                'price' => 500000,
                'duration_days' => 3,
                'is_popular' => true,
                'description' => 'Pilihan tepat untuk pendaftaran HKI dengan harga terjangkau',
                'is_active' => true
            ]
        );
        $standarPackage->features()->sync([
            $eSertifikat->id => ['feature_value' => 'Termasuk'],
            $prosesKerja->id => ['feature_value' => '3 Hari'],
            $konsultasiGratis->id => ['feature_value' => 'Termasuk'],
            $revisiDokumen->id => ['feature_value' => '2x'],
            $trackingStatus->id => ['feature_value' => 'Termasuk'],
            $priorityProcess->id => ['feature_value' => 'Termasuk'],
            $whatsappPriority->id => ['feature_value' => 'Termasuk'],
        ]);

        // // 2. Express Package
        $expressPackage = HkiPricingPackage::updateOrCreate(
            ['name' => 'Express'], // Find by name
            [
                'icon' => 'ion:flash-outline',
                'color' => 'purple',
                'price' => 750000,
                'duration_days' => 1,
                'is_popular' => false,
                'description' => 'Solusi cepat untuk kebutuhan mendesak dengan layanan prioritas',
                'is_active' => true
            ]
        );
        $expressPackage->features()->sync([
            $eSertifikat->id => ['feature_value' => 'Termasuk'],
            $prosesKerja->id => ['feature_value' => '1 Hari'],
            $konsultasiGratis->id => ['feature_value' => 'Termasuk'],
            $revisiDokumen->id => ['feature_value' => 'Unlimited'],
            $trackingStatus->id => ['feature_value' => 'Termasuk'],
            $priorityProcess->id => ['feature_value' => 'Termasuk'],
            $whatsappPriority->id => ['feature_value' => 'Termasuk'],
        ]);


        // User::factory(10)->create();

        //     User::factory()->create([
        //         'name' => 'Test User',
        //         'email' => 'test@example.com',
        //     ]);
    }
}
