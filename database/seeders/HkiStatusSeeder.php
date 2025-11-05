<?php

namespace Database\Seeders;

use App\Models\HkiStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HkiStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        HkiStatus::firstOrCreate([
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
        ]);
    }
}
