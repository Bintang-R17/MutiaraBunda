<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('obat')->insert([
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
        ]);
    }
}
