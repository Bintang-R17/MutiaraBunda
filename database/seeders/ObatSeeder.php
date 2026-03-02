<?php

namespace Database\Seeders;

use App\Models\Obat;
use Illuminate\Database\Seeder;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        $obats = [
            [
                'id' => 1,
                'nama' => 'Paracetamol 500mg',
                'jenis_obat' => 'Tablet',
                'harga' => 5000,
            ],
            [
                'id' => 2,
                'nama' => 'Amoxicillin 500mg',
                'jenis_obat' => 'Kapsul',
                'harga' => 8000,
            ],
            [
                'id' => 3,
                'nama' => 'Vitamin C 1000mg',
                'jenis_obat' => 'Tablet',
                'harga' => 3000,
            ],
            [
                'id' => 4,
                'nama' => 'Antasida Sirup',
                'jenis_obat' => 'Sirup',
                'harga' => 15000,
            ],
            [
                'id' => 5,
                'nama' => 'Salep Kulit',
                'jenis_obat' => 'Salep',
                'harga' => 12000,
            ],
            [
                'id' => 6,
                'nama' => 'Obat Batuk',
                'jenis_obat' => 'Sirup',
                'harga' => 18000,
            ],
        ];

        foreach ($obats as $obat) {
            Obat::updateOrCreate(
                ['id' => $obat['id']],
                $obat
            );
        }
    }
}
