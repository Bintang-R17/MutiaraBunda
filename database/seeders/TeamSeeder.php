<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teams = [
            [
                'name' => 'Bidan Andini',
                'speciality' => 'Kebidanan & Kehamilan',
                'education' => 'S1 Kebidanan',
                'experience' => '12 tahun',
                'description' => 'Mendampingi pemeriksaan kehamilan dan persalinan dengan pendekatan yang kalem dan informatif.',
                'schedule' => 'Senin - Jumat, 08.00 - 16.00',
                'photo' => null, // Upload via Admin Panel
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'dr. Raka Mahendra',
                'speciality' => 'Kesehatan Anak',
                'education' => 'S1 Kedokteran',
                'experience' => '10 tahun',
                'description' => 'Fokus pada tumbuh kembang, imunisasi, dan konsultasi kesehatan anak usia dini.',
                'schedule' => 'Selasa - Sabtu, 09.00 - 17.00',
                'photo' => null,
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Bidan Kartika',
                'speciality' => 'Persalinan & Pasca Persalinan',
                'education' => 'D4 Kebidanan',
                'experience' => '9 tahun',
                'description' => 'Menemani masa pemulihan ibu dan bayi, termasuk edukasi menyusui dan perawatan bayi baru lahir.',
                'schedule' => 'Senin - Kamis, 10.00 - 18.00',
                'photo' => null,
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Ns. Wulan Pratiwi',
                'speciality' => 'Keperawatan Umum',
                'education' => 'S1 Keperawatan',
                'experience' => '7 tahun',
                'description' => 'Melayani pemeriksaan tanda vital, tindakan dasar, dan koordinasi rujukan bila diperlukan.',
                'schedule' => 'Jumat - Minggu, 08.00 - 16.00',
                'photo' => null,
                'display_order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($teams as $teamData) {
            Team::updateOrCreate(
                ['name' => $teamData['name']],
                $teamData
            );
        }
    }
}
