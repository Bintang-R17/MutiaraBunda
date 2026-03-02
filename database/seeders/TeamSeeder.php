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
                'name' => 'Erni Puji Estri',
                'speciality' => 'Bidan',
                'education' => 'S1 Kebidanan',
                'experience' => '10',
                'description' => 'Spesialis dalam penanganan penyakit umum dengan pengalaman lebih dari 10 tahun.',
                'schedule' => 'Senin - Sabtu',
                'photo' => null, // Upload via Admin Panel
                'display_order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Bidan Sri Wahyuni',
                'speciality' => 'Bidan',
                'education' => 'D3 Kebidanan',
                'experience' => '15',
                'description' => 'Berpengalaman dalam kesehatan ibu dan anak, serta KB.',
                'schedule' => 'Selasa, Kamis, Sabtu',
                'photo' => null,
                'display_order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Bidan Dewi Sartika',
                'speciality' => 'Bidan',
                'education' => 'D3 Kebidanan',
                'experience' => '12',
                'description' => 'Ahli dalam persalinan normal dan perawatan ibu hamil.',
                'schedule' => 'Senin - Jumat',
                'photo' => null,
                'display_order' => 3,
                'is_active' => true,
            ],
            [
                'name' => 'Bidan Dian Pertiwi',
                'speciality' => 'Bidan',
                'education' => 'D4 Kebidanan',
                'experience' => '8',
                'description' => 'Berpengalaman dalam KB, KIA, dan kesehatan reproduksi.',
                'schedule' => 'Senin, Rabu, Jumat',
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

