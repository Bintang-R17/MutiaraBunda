<?php

namespace Database\Seeders;

use App\Models\DoctorVisit;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DoctorVisitSeeder extends Seeder
{
    /**
     * Contoh jadwal: Sabtu minggu ke-2 dan ke-4 bulan ini dan bulan depan.
     * Nama dokter dan tanggal asli diatur dari admin.
     */
    public function run(): void
    {
        $months = [now()->startOfMonth(), now()->startOfMonth()->addMonthNoOverflow()];

        foreach ($months as $month) {
            foreach (['second', 'fourth'] as $week) {
                $date = Carbon::parse("{$week} saturday of {$month->format('F Y')}");

                DoctorVisit::updateOrCreate(
                    ['visit_date' => $date->toDateString()],
                    [
                        'doctor_name' => 'dr. Nama Dokter, Sp.OG',
                        'doctor_title' => 'Dokter kandungan mitra',
                        'start_time' => '09:00',
                        'end_time' => '13:00',
                        'services' => 'USG & pemeriksaan kehamilan',
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
