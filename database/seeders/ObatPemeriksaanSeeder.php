<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ObatPemeriksaanSeeder extends Seeder
{
    public function run(): void
    {
        $obatPemeriksaan = [
            // PMR001 - Demam dan flu
            ['tambah_data_id' => 'PMR001', 'id_obat' => 1, 'jumlah' => 10, 'subtotal' => 50000],
            
            // PMR002 - Kontrol kesehatan
            ['tambah_data_id' => 'PMR002', 'id_obat' => 3, 'jumlah' => 10, 'subtotal' => 30000],
            
            // PMR003 - Sakit kepala
            ['tambah_data_id' => 'PMR003', 'id_obat' => 1, 'jumlah' => 5, 'subtotal' => 25000],
            
            // PMR004 - Infeksi tenggorokan
            ['tambah_data_id' => 'PMR004', 'id_obat' => 2, 'jumlah' => 10, 'subtotal' => 80000],
            
            // PMR005 - Batuk dan pilek
            ['tambah_data_id' => 'PMR005', 'id_obat' => 6, 'jumlah' => 2, 'subtotal' => 36000],
            ['tambah_data_id' => 'PMR005', 'id_obat' => 3, 'jumlah' => 5, 'subtotal' => 15000],
            
            // PMR006 - Anemia ringan
            ['tambah_data_id' => 'PMR006', 'id_obat' => 3, 'jumlah' => 20, 'subtotal' => 60000],
            
            // PMR007 - Kontrol anemia
            ['tambah_data_id' => 'PMR007', 'id_obat' => 3, 'jumlah' => 10, 'subtotal' => 30000],
            
            // PMR008 - Maag akut
            ['tambah_data_id' => 'PMR008', 'id_obat' => 4, 'jumlah' => 3, 'subtotal' => 45000],
            
            // PMR009 - Kontrol maag
            ['tambah_data_id' => 'PMR009', 'id_obat' => 4, 'jumlah' => 2, 'subtotal' => 30000],
            
            // PMR010 - Alergi kulit
            ['tambah_data_id' => 'PMR010', 'id_obat' => 5, 'jumlah' => 3, 'subtotal' => 36000],
            
            // PMR011 - Demam tinggi
            ['tambah_data_id' => 'PMR011', 'id_obat' => 1, 'jumlah' => 15, 'subtotal' => 75000],
        ];

        foreach ($obatPemeriksaan as $op) {
            DB::table('obat_pemeriksaan')->updateOrInsert(
                [
                    'tambah_data_id' => $op['tambah_data_id'],
                    'id_obat' => $op['id_obat']
                ],
                $op
            );
        }
    }
}
