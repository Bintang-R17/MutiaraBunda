<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObatPemeriksaanSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('obat_pemeriksaan')->insert([
            // PMR001 - Demam dan flu
            ['id_pemeriksaan' => 'PMR001', 'id_obat' => 1, 'jumlah' => 10, 'subtotal' => 50000],
            
            // PMR002 - Kontrol kesehatan
            ['id_pemeriksaan' => 'PMR002', 'id_obat' => 3, 'jumlah' => 10, 'subtotal' => 30000],
            
            // PMR003 - Sakit kepala
            ['id_pemeriksaan' => 'PMR003', 'id_obat' => 1, 'jumlah' => 5, 'subtotal' => 25000],
            
            // PMR004 - Infeksi tenggorokan
            ['id_pemeriksaan' => 'PMR004', 'id_obat' => 2, 'jumlah' => 10, 'subtotal' => 80000],
            
            // PMR005 - Batuk dan pilek
            ['id_pemeriksaan' => 'PMR005', 'id_obat' => 6, 'jumlah' => 2, 'subtotal' => 36000],
            ['id_pemeriksaan' => 'PMR005', 'id_obat' => 3, 'jumlah' => 5, 'subtotal' => 15000],
            
            // PMR006 - Anemia ringan
            ['id_pemeriksaan' => 'PMR006', 'id_obat' => 3, 'jumlah' => 20, 'subtotal' => 60000],
            
            // PMR007 - Kontrol anemia
            ['id_pemeriksaan' => 'PMR007', 'id_obat' => 3, 'jumlah' => 10, 'subtotal' => 30000],
            
            // PMR008 - Maag akut
            ['id_pemeriksaan' => 'PMR008', 'id_obat' => 4, 'jumlah' => 3, 'subtotal' => 45000],
            
            // PMR009 - Kontrol maag
            ['id_pemeriksaan' => 'PMR009', 'id_obat' => 4, 'jumlah' => 2, 'subtotal' => 30000],
            
            // PMR010 - Alergi kulit
            ['id_pemeriksaan' => 'PMR010', 'id_obat' => 5, 'jumlah' => 3, 'subtotal' => 36000],
            
            // PMR011 - Demam tinggi
            ['id_pemeriksaan' => 'PMR011', 'id_obat' => 1, 'jumlah' => 15, 'subtotal' => 75000],
        ]);
    }
}
