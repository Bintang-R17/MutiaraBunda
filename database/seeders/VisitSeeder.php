<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VisitSeeder extends Seeder
{
    /**
     * Seed visits yang terintegrasi dengan data pemeriksaan (tambah_data)
     * Setiap pemeriksaan akan punya visit parent
     */
    public function run(): void
    {
        $visits = [
            // Visit 1 - Pasien 1 (PMR001)
            [
                'id' => 1,
                'patient_id' => 1,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(30)->setTime(9, 0),
                'waktu_selesai' => Carbon::now()->subDays(30)->setTime(9, 45),
                'catatan_singkat' => 'Pasien datang dengan keluhan demam dan flu',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(30),
                'updated_at' => Carbon::now()->subDays(30),
            ],
            
            // Visit 2 - Pasien 1 (PMR002)
            [
                'id' => 2,
                'patient_id' => 1,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(15)->setTime(10, 0),
                'waktu_selesai' => Carbon::now()->subDays(15)->setTime(10, 30),
                'catatan_singkat' => 'Kontrol kesehatan rutin',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(15),
                'updated_at' => Carbon::now()->subDays(15),
            ],
            
            // Visit 3 - Pasien 1 (PMR003)
            [
                'id' => 3,
                'patient_id' => 1,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(2)->setTime(14, 0),
                'waktu_selesai' => Carbon::now()->subDays(2)->setTime(14, 30),
                'catatan_singkat' => 'Keluhan sakit kepala dan mual',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(2),
                'updated_at' => Carbon::now()->subDays(2),
            ],
            
            // Visit 4 - Pasien 2 (PMR004)
            [
                'id' => 4,
                'patient_id' => 2,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(20)->setTime(11, 0),
                'waktu_selesai' => Carbon::now()->subDays(20)->setTime(11, 40),
                'catatan_singkat' => 'Infeksi tenggorokan',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(20),
                'updated_at' => Carbon::now()->subDays(20),
            ],
            
            // Visit 5 - Pasien 2 (PMR005)
            [
                'id' => 5,
                'patient_id' => 2,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(5)->setTime(9, 30),
                'waktu_selesai' => Carbon::now()->subDays(5)->setTime(10, 0),
                'catatan_singkat' => 'Batuk dan pilek',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(5),
                'updated_at' => Carbon::now()->subDays(5),
            ],
            
            // Visit 6 - Pasien 3 (PMR006)
            [
                'id' => 6,
                'patient_id' => 3,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(45)->setTime(8, 30),
                'waktu_selesai' => Carbon::now()->subDays(45)->setTime(9, 15),
                'catatan_singkat' => 'Pemeriksaan anemia',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(45),
                'updated_at' => Carbon::now()->subDays(45),
            ],
            
            // Visit 7 - Pasien 3 (PMR007)
            [
                'id' => 7,
                'patient_id' => 3,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(30)->setTime(13, 0),
                'waktu_selesai' => Carbon::now()->subDays(30)->setTime(13, 30),
                'catatan_singkat' => 'Kontrol anemia',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(30),
                'updated_at' => Carbon::now()->subDays(30),
            ],
            
            // Visit 8 - Pasien 3 (PMR008)
            [
                'id' => 8,
                'patient_id' => 3,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(10)->setTime(10, 30),
                'waktu_selesai' => Carbon::now()->subDays(10)->setTime(11, 15),
                'catatan_singkat' => 'Keluhan maag',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(10),
                'updated_at' => Carbon::now()->subDays(10),
            ],
            
            // Visit 9 - Pasien 3 (PMR009)
            [
                'id' => 9,
                'patient_id' => 3,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(1)->setTime(15, 0),
                'waktu_selesai' => Carbon::now()->subDays(1)->setTime(15, 30),
                'catatan_singkat' => 'Kontrol maag',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(1),
                'updated_at' => Carbon::now()->subDays(1),
            ],
            
            // Visit 10 - Pasien 4 (PMR010)
            [
                'id' => 10,
                'patient_id' => 4,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->subDays(7)->setTime(11, 30),
                'waktu_selesai' => Carbon::now()->subDays(7)->setTime(12, 0),
                'catatan_singkat' => 'Alergi kulit',
                'status' => 'completed',
                'created_at' => Carbon::now()->subDays(7),
                'updated_at' => Carbon::now()->subDays(7),
            ],
            
            // Visit 11 - Pasien 5 (PMR011)
            [
                'id' => 11,
                'patient_id' => 5,
                'bidan_id' => 1,
                'jenis_kunjungan' => 'umum',
                'waktu_datang' => Carbon::now()->setTime(9, 0),
                'waktu_selesai' => null,
                'catatan_singkat' => 'Demam tinggi - sedang ditangani',
                'status' => 'in_progress',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        foreach ($visits as $visit) {
            $visitId = $visit['id'];
            unset($visit['created_at'], $visit['updated_at']);
            
            DB::table('visits')->updateOrInsert(
                ['id' => $visitId],
                $visit
            );
        }
        
        // Update tambah_data dengan visit_id yang sesuai
        // PMR001 -> visit 1, PMR002 -> visit 2, dst
        for ($i = 1; $i <= 11; $i++) {
            DB::table('tambah_data')
                ->where('id', $i)
                ->update(['visit_id' => $i]);
        }
    }
}
