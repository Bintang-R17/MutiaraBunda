<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PemeriksaanSeeder extends Seeder
{
    public function run(): void
    {
        $pemeriksaan = [
            // Pasien 1 - Siti Aminah (3 kunjungan)
            [
                'id_pemeriksaan' => 'PMR001',
                'id_pasien' => 1,
                'jenis_kunjungan' => 'Konsultasi Umum',
                'tanggal_periksa' => Carbon::now()->subDays(30),
                'tensi' => '120/80',
                'suhu' => 37.8,
                'umur' => 38,
                'tinggi_badan' => 160,
                'berat_badan' => 55,
                'nama_pemeriksa' => 'Dr. Andi Wijaya',
                'diagnosa' => 'Demam dan flu ringan',
                'tindakan' => 'Pemberian obat penurun panas dan vitamin',
                'total_harga' => 50000,
                'status' => 'completed',
            ],
            [
                'id_pemeriksaan' => 'PMR002',
                'id_pasien' => 1,
                'jenis_kunjungan' => 'Kontrol Rutin',
                'tanggal_periksa' => Carbon::now()->subDays(15),
                'tensi' => '115/75',
                'suhu' => 36.5,
                'umur' => 38,
                'tinggi_badan' => 160,
                'berat_badan' => 54,
                'nama_pemeriksa' => 'Dr. Andi Wijaya',
                'diagnosa' => 'Kontrol kesehatan rutin',
                'tindakan' => 'Pemeriksaan umum dan vitamin',
                'total_harga' => 35000,
                'status' => 'completed',
            ],
            [
                'id_pemeriksaan' => 'PMR003',
                'id_pasien' => 1,
                'jenis_kunjungan' => 'Konsultasi Umum',
                'tanggal_periksa' => Carbon::now()->subDays(2),
                'tensi' => '118/78',
                'suhu' => 36.7,
                'umur' => 38,
                'tinggi_badan' => 160,
                'berat_badan' => 55,
                'nama_pemeriksa' => 'Dr. Sarah Putri',
                'diagnosa' => 'Sakit kepala dan mual',
                'tindakan' => 'Pemberian obat pereda nyeri',
                'total_harga' => 45000,
                'status' => 'completed',
            ],
            
            // Pasien 2 - Budi Santoso (2 kunjungan)
            [
                'id_pemeriksaan' => 'PMR004',
                'id_pasien' => 2,
                'jenis_kunjungan' => 'Konsultasi Umum',
                'tanggal_periksa' => Carbon::now()->subDays(20),
                'tensi' => '130/85',
                'suhu' => 37.5,
                'umur' => 33,
                'tinggi_badan' => 175,
                'berat_badan' => 75,
                'nama_pemeriksa' => 'Dr. Andi Wijaya',
                'diagnosa' => 'Infeksi tenggorokan',
                'tindakan' => 'Pemberian antibiotik dan obat kumur',
                'total_harga' => 80000,
                'status' => 'completed',
            ],
            [
                'id_pemeriksaan' => 'PMR005',
                'id_pasien' => 2,
                'jenis_kunjungan' => 'Konsultasi Umum',
                'tanggal_periksa' => Carbon::now()->subDays(5),
                'tensi' => '125/80',
                'suhu' => 37.2,
                'umur' => 33,
                'tinggi_badan' => 175,
                'berat_badan' => 74,
                'nama_pemeriksa' => 'Dr. Sarah Putri',
                'diagnosa' => 'Batuk dan pilek',
                'tindakan' => 'Pemberian obat batuk dan vitamin',
                'total_harga' => 55000,
                'status' => 'completed',
            ],
            
            // Pasien 3 - Dewi Lestari (4 kunjungan)
            [
                'id_pemeriksaan' => 'PMR006',
                'id_pasien' => 3,
                'jenis_kunjungan' => 'Pemeriksaan Khusus',
                'tanggal_periksa' => Carbon::now()->subDays(45),
                'tensi' => '110/70',
                'suhu' => 36.4,
                'umur' => 35,
                'tinggi_badan' => 158,
                'berat_badan' => 50,
                'nama_pemeriksa' => 'Dr. Andi Wijaya',
                'diagnosa' => 'Anemia ringan',
                'tindakan' => 'Pemberian suplemen zat besi',
                'total_harga' => 65000,
                'status' => 'completed',
            ],
            [
                'id_pemeriksaan' => 'PMR007',
                'id_pasien' => 3,
                'jenis_kunjungan' => 'Kontrol Rutin',
                'tanggal_periksa' => Carbon::now()->subDays(30),
                'tensi' => '112/72',
                'suhu' => 36.6,
                'umur' => 35,
                'tinggi_badan' => 158,
                'berat_badan' => 51,
                'nama_pemeriksa' => 'Dr. Sarah Putri',
                'diagnosa' => 'Kontrol anemia',
                'tindakan' => 'Lanjut suplemen zat besi',
                'total_harga' => 40000,
                'status' => 'completed',
            ],
            [
                'id_pemeriksaan' => 'PMR008',
                'id_pasien' => 3,
                'jenis_kunjungan' => 'Konsultasi Umum',
                'tanggal_periksa' => Carbon::now()->subDays(10),
                'tensi' => '115/75',
                'suhu' => 36.8,
                'umur' => 35,
                'tinggi_badan' => 158,
                'berat_badan' => 52,
                'nama_pemeriksa' => 'Dr. Andi Wijaya',
                'diagnosa' => 'Maag akut',
                'tindakan' => 'Pemberian antasida dan diet sehat',
                'total_harga' => 70000,
                'status' => 'completed',
            ],
            [
                'id_pemeriksaan' => 'PMR009',
                'id_pasien' => 3,
                'jenis_kunjungan' => 'Kontrol Rutin',
                'tanggal_periksa' => Carbon::now()->subDays(1),
                'tensi' => '115/75',
                'suhu' => 36.7,
                'umur' => 35,
                'tinggi_badan' => 158,
                'berat_badan' => 52,
                'nama_pemeriksa' => 'Dr. Sarah Putri',
                'diagnosa' => 'Kontrol maag',
                'tindakan' => 'Lanjut pengobatan maag',
                'total_harga' => 45000,
                'status' => 'completed',
            ],
            
            // Pasien 4 - Ahmad Hidayat (1 kunjungan)
            [
                'id_pemeriksaan' => 'PMR010',
                'id_pasien' => 4,
                'jenis_kunjungan' => 'Konsultasi Umum',
                'tanggal_periksa' => Carbon::now()->subDays(7),
                'tensi' => '120/80',
                'suhu' => 36.5,
                'umur' => 28,
                'tinggi_badan' => 170,
                'berat_badan' => 68,
                'nama_pemeriksa' => 'Dr. Andi Wijaya',
                'diagnosa' => 'Alergi kulit',
                'tindakan' => 'Pemberian salep dan antihistamin',
                'total_harga' => 60000,
                'status' => 'completed',
            ],
            
            // Pasien 5 - Rina Wijaya (pending)
            [
                'id_pemeriksaan' => 'PMR011',
                'id_pasien' => 5,
                'jenis_kunjungan' => 'Gawat Darurat',
                'tanggal_periksa' => Carbon::now(),
                'tensi' => '125/82',
                'suhu' => 38.5,
                'umur' => 31,
                'tinggi_badan' => 162,
                'berat_badan' => 58,
                'nama_pemeriksa' => 'Dr. Sarah Putri',
                'diagnosa' => 'Demam tinggi',
                'tindakan' => 'Pemberian obat penurun panas',
                'total_harga' => 75000,
                'status' => 'pending',
            ],
        ];

        foreach ($pemeriksaan as $data) {
            DB::table('tambah_data')->updateOrInsert(
                ['id_pemeriksaan' => $data['id_pemeriksaan']],
                $data
            );
        }
    }
}
