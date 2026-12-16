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
                'icon' => 'sparkles',
                'title' => 'Ruang Tunggu yang Tenang',
                'description' => 'Tempat duduk yang lapang, cahaya lembut, dan bacaan anak agar menunggu terasa lebih ringan.',
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'icon' => 'shield-check',
                'title' => 'Ruang Pemeriksaan Privat',
                'description' => 'Setiap konsultasi dilakukan dalam ruang tersendiri untuk menjaga kenyamanan dan kerahasiaan.',
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'icon' => 'baby',
                'title' => 'Ruang Persalinan',
                'description' => 'Area persalinan yang bersih dan hangat, didukung peralatan dasar untuk pendampingan ibu dan bayi.',
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'icon' => 'sparkles',
                'title' => 'Apotek Internal',
                'description' => 'Obat dan vitamin yang diresepkan dapat diambil langsung setelah pemeriksaan.',
                'display_order' => 4,
                'is_active' => true,
            ],
            [
                'icon' => 'clipboard-document-check',
                'title' => 'Laboratorium',
                'description' => 'Pemeriksaan penunjang rutin tersedia di lokasi untuk hasil yang lebih cepat dan mudah dipantau.',
                'display_order' => 5,
                'is_active' => true,
            ],
            [
                'icon' => 'sparkles',
                'title' => 'Mushola',
                'description' => 'Ruang kecil untuk beristirahat dan berdoa, tersedia bagi keluarga yang membutuhkan.',
                'display_order' => 6,
                'is_active' => true,
            ],
            [
                'icon' => 'sparkles',
                'title' => 'Koneksi & Area Kerja',
                'description' => 'Wi-Fi dan sudut kerja sederhana membuat waktu tunggu tetap produktif.',
                'display_order' => 7,
                'is_active' => true,
            ],
            [
                'icon' => 'map-pin',
                'title' => 'Area Parkir',
                'description' => 'Akses parkir yang mudah dijangkau, dekat dengan pintu masuk utama klinik.',
                'display_order' => 8,
                'is_active' => true,
            ],
        ];

        foreach ($facilities as $facility) {
            Facility::updateOrCreate(
                ['title' => $facility['title']],
                $facility
            );
        }
    }
}
