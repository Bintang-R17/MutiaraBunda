<?php

namespace Database\Seeders;

use App\Models\Facility;
use Illuminate\Database\Seeder;

class FacilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $facilities = [
            [
                'icon' => 'bi-tv',
                'title' => 'Ruang Tunggu Nyaman',
                'description' => 'Area tunggu yang luas dan nyaman dengan AC',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'icon' => 'bi-shield-plus',
                'title' => 'Unit Gawat Darurat',
                'description' => 'Siap siaga 24 jam untuk kondisi darurat',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'icon' => 'bi-capsule',
                'title' => 'Apotek',
                'description' => 'Obat-obatan lengkap dan konsultasi farmasi',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'icon' => 'bi-clipboard2-pulse',
                'title' => 'Radiologi',
                'description' => 'Peralatan X-Ray dan USG modern',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'icon' => 'fas fa-mosque',
                'title' => 'Mushola',
                'description' => 'Tempat Sholat yang nyaman',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'icon' => 'bi-wifi',
                'title' => 'Free Wi-Fi',
                'description' => 'Koneksi internet cepat di seluruh area',
                'display_order' => 6,
                'is_active' => true,
            ],
            [
                'icon' => 'bi-p-circle',
                'title' => 'Area Parkir Luas',
                'description' => 'Parkir aman dan nyaman untuk pasien',
                'display_order' => 7,
                'is_active' => true,
            ],
            [
                'icon' => 'bi-geo-alt',
                'title' => 'Lokasi Strategis',
                'description' => 'Lokasi yang dapat mudah ditemukan',
                'display_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::create($facility);
        }
    }
}
