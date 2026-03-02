<?php

namespace Database\Seeders;

use App\Models\Pasien;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class PasienSeeder extends Seeder
{
    public function run(): void
    {
        $pasiens = [
            [
                'id' => 1,
                'nama' => 'Siti Aminah',
                'alamat' => 'Jl. Merdeka No. 123, Jakarta',
                'no_telp' => '081234567890',
                'tanggal_lahir' => '1985-05-15',
                'jenis_kelamin' => 'P',
            ],
            [
                'id' => 2,
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl. Sudirman No. 45, Bandung',
                'no_telp' => '081234567891',
                'tanggal_lahir' => '1990-08-20',
                'jenis_kelamin' => 'L',
            ],
            [
                'id' => 3,
                'nama' => 'Dewi Lestari',
                'alamat' => 'Jl. Ahmad Yani No. 78, Surabaya',
                'no_telp' => '081234567892',
                'tanggal_lahir' => '1988-03-10',
                'jenis_kelamin' => 'P',
            ],
            [
                'id' => 4,
                'nama' => 'Ahmad Hidayat',
                'alamat' => 'Jl. Gatot Subroto No. 90, Yogyakarta',
                'no_telp' => '081234567893',
                'tanggal_lahir' => '1995-12-05',
                'jenis_kelamin' => 'L',
            ],
            [
                'id' => 5,
                'nama' => 'Rina Wijaya',
                'alamat' => 'Jl. Diponegoro No. 34, Semarang',
                'no_telp' => '081234567894',
                'tanggal_lahir' => '1992-07-25',
                'jenis_kelamin' => 'P',
            ],
        ];

        foreach ($pasiens as $pasien) {
            Pasien::updateOrCreate(
                ['id' => $pasien['id']],
                $pasien
            );
        }
    }
}
