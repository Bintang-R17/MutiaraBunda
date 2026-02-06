<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'icon' => 'bi bi-heart-pulse-fill',
                'title' => 'Pemeriksaan Umum',
                'description' => 'Layanan pemeriksaan kesehatan umum untuk semua anggota keluarga dengan dokter berpengalaman.',
                'display_order' => 1,
            ],
            [
                'icon' => 'bi bi-people-fill',
                'title' => 'Spesialis Anak',
                'description' => 'Pelayanan kesehatan khusus untuk anak dengan dokter spesialis anak yang ramah dan profesional.',
                'display_order' => 2,
            ],
            [
                'icon' => 'bi bi-heart-fill',
                'title' => 'Kebidanan & Kandungan',
                'description' => 'Layanan kesehatan ibu dan anak, termasuk pemeriksaan kehamilan dan persalinan.',
                'display_order' => 3,
            ],
            [
                'icon' => 'bi bi-capsule',
                'title' => 'Apotek',
                'description' => 'Apotek lengkap dengan obat-obatan berkualitas dan pelayanan farmasi profesional.',
                'display_order' => 4,
            ],
            [
                'icon' => 'bi bi-activity',
                'title' => 'Laboratorium',
                'description' => 'Fasilitas laboratorium modern untuk berbagai jenis pemeriksaan dan tes kesehatan.',
                'display_order' => 5,
            ],
            [
                'icon' => 'bi bi-calendar-check',
                'title' => 'Pelayanan 24 Jam',
                'description' => 'Layanan kesehatan 24 jam untuk kebutuhan medis darurat Anda dan keluarga.',
                'display_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::create(array_merge($service, ['is_active' => true]));
        }
    }
}
