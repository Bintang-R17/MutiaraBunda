<?php

namespace Database\Seeders;

use App\Models\Treatment;
use Illuminate\Database\Seeder;

class TreatmentSeeder extends Seeder
{
    /**
     * Harga contoh; ganti dari admin dengan harga asli praktik.
     */
    public function run(): void
    {
        $treatments = [
            ['category' => 'spa_mom', 'name' => 'Pijat Ibu Hamil', 'audience' => 'Usia kehamilan 4 bulan ke atas', 'duration_minutes' => 60, 'price' => 150000,
                'description' => 'Membantu meredakan pegal di punggung, pinggang, dan kaki, sehingga Bunda lebih rileks dan tidur lebih nyenyak.'],
            ['category' => 'spa_mom', 'name' => 'Pijat Nifas', 'audience' => 'Setelah melahirkan', 'duration_minutes' => 75, 'price' => 175000,
                'description' => 'Membantu otot yang tegang setelah persalinan terasa lebih ringan dan mendukung waktu istirahat Bunda di masa pemulihan.'],
            ['category' => 'spa_mom', 'name' => 'Pijat Laktasi', 'audience' => 'Ibu menyusui', 'duration_minutes' => 45, 'price' => 125000,
                'description' => 'Membantu memperlancar aliran ASI dan meredakan rasa penuh pada payudara, disertai tips pelekatan dari bidan.'],
            ['category' => 'spa_baby', 'name' => 'Pijat Bayi', 'audience' => 'Usia 1 – 12 bulan', 'duration_minutes' => 30, 'price' => 85000,
                'description' => 'Membantu bayi lebih rileks, tidur lebih nyenyak, dan mengurangi rasa kembung. Waktu yang baik juga untuk mempererat ikatan dengan Bunda.'],
            ['category' => 'spa_baby', 'name' => 'Baby Spa', 'audience' => 'Usia 3 – 12 bulan', 'duration_minutes' => 60, 'price' => 120000,
                'description' => 'Berendam air hangat dengan pelampung leher lalu pijat bayi. Gerakan di air membantu melatih otot dan koordinasi si kecil.'],
            ['category' => 'spa_baby', 'name' => 'Kids Spa', 'audience' => 'Usia 1 – 5 tahun', 'duration_minutes' => 45, 'price' => 100000,
                'description' => 'Pijat lembut untuk balita yang aktif, membantu anak lebih tenang setelah bermain dan beristirahat lebih nyaman.'],
            ['category' => 'yoga', 'name' => 'Per sesi', 'audience' => 'Usia kehamilan 20 minggu ke atas', 'schedule' => 'Minggu, 08.00 – 09.30', 'duration_minutes' => 90, 'price' => 75000],
            ['category' => 'yoga', 'name' => 'Paket 4 sesi', 'audience' => 'Usia kehamilan 20 minggu ke atas', 'schedule' => 'Minggu, 08.00 – 09.30', 'duration_minutes' => 90, 'price' => 260000],
            ['category' => 'usg', 'name' => 'USG 2D', 'price' => 150000],
            ['category' => 'usg', 'name' => 'USG 4D', 'price' => 300000],
        ];

        foreach ($treatments as $order => $treatment) {
            Treatment::updateOrCreate(
                ['category' => $treatment['category'], 'name' => $treatment['name']],
                $treatment + ['display_order' => $order + 1, 'is_active' => true]
            );
        }
    }
}
