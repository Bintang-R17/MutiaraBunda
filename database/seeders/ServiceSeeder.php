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
                'icon' => 'heart-pulse',
                'title' => 'Pemeriksaan Kehamilan',
                'description' => 'Pantau tumbuh kembang janin dan kesehatan ibu melalui pemeriksaan rutin, edukasi, dan diskusi yang tenang bersama bidan kami.',
                'display_order' => 1,
            ],
            [
                'icon' => 'baby',
                'title' => 'Persalinan & Pemulihan',
                'description' => 'Pendampingan persalinan yang aman disusul perawatan pasca melahirkan untuk ibu dan bayi di ruang yang nyaman.',
                'display_order' => 2,
            ],
            [
                'icon' => 'shield-check',
                'title' => 'Imunisasi Anak',
                'description' => 'Jadwal imunisasi dan tumbuh kembang anak dipantau sesuai usia, dengan penjelasan orang tua tanpa terburu-buru.',
                'display_order' => 3,
            ],
            [
                'icon' => 'clipboard-document-check',
                'title' => 'Kesehatan Umum',
                'description' => 'Konsultasi keluhan sehari-hari, pemeriksaan tanda vital, dan rujukan bila diperlukan.',
                'display_order' => 4,
            ],
            [
                'icon' => 'sparkles',
                'title' => 'Keluarga Berencana',
                'description' => 'Pilihan kontrasepsi yang dijelaskan jelas, disesuaikan dengan kebutuhan dan rencana keluarga Anda.',
                'display_order' => 5,
            ],
            [
                'icon' => 'clipboard-document-check',
                'title' => 'Laboratorium & Apotek',
                'description' => 'Pemeriksaan penunjang dan obat dalam satu tempat agar perawatan tetap sederhana dan berkesinambungan.',
                'display_order' => 6,
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['title' => $service['title']],
                array_merge($service, ['is_active' => true])
            );
        }
    }
}
