<?php

namespace Database\Seeders;

use App\Models\Pemeriksaan;
use App\Models\Visit;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FixPemeriksaanVisitIdSeeder extends Seeder
{
    /**
     * Perbaiki data pemeriksaan lama yang tidak punya visit_id
     * Link pemeriksaan dengan visit berdasarkan patient_id dan tanggal
     */
    public function run(): void
    {
        $this->command->info('🔄 Memperbaiki data pemeriksaan lama...');

        // Ambil semua pemeriksaan yang tidak punya visit_id
        $pemeriksaanTanpaVisit = Pemeriksaan::whereNull('visit_id')
            ->orWhere('visit_id', 0)
            ->get();

        $found = 0;
        $notFound = 0;

        foreach ($pemeriksaanTanpaVisit as $pemeriksaan) {
            // Cari visit yang match berdasarkan patient_id dan tanggal
            $visit = Visit::where('patient_id', $pemeriksaan->id_pasien)
                ->whereDate('waktu_datang', $pemeriksaan->tanggal_periksa)
                ->first();

            if ($visit) {
                $pemeriksaan->visit_id = $visit->id;
                $pemeriksaan->save();
                $found++;
                $this->command->info("✅ {$pemeriksaan->id_pemeriksaan} -> Visit #{$visit->id}");
            } else {
                $notFound++;
                $this->command->warn("⚠️  {$pemeriksaan->id_pemeriksaan} - Visit tidak ditemukan");
            }
        }

        $this->command->info("\n📊 Hasil:");
        $this->command->info("   ✅ Berhasil di-link: {$found}");
        $this->command->info("   ⚠️  Tidak ditemukan: {$notFound}");
    }
}
