<?php

namespace App\Console\Commands;

use App\Models\ImmunizationRecord;
use App\Models\ImmunizationRegistration;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class MigrateLegacyImmunization extends Command
{
    protected $signature = 'immunization:migrate-legacy
                            {--dry-run : Tampilkan rencana migrasi tanpa menulis ke database}';

    protected $description = 'Migrasikan data bayi dan registrasi imunisasi lama ke pasien, visit, pemeriksaan, dan immunization_records';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $registrations = ImmunizationRegistration::with(['baby', 'vaccines', 'petugasVaksinasi', 'petugasRegistrasi'])
            ->whereNull('migrated_at')
            ->orderBy('id')
            ->get();

        if ($registrations->isEmpty()) {
            $this->info('Tidak ada registrasi imunisasi lama yang perlu dimigrasikan.');
            return self::SUCCESS;
        }

        $stats = [
            'pasien_baru' => 0,
            'pasien_linked' => 0,
            'visit_baru' => 0,
            'pemeriksaan_baru' => 0,
            'record_vaksin' => 0,
            'skip' => 0,
            'total_harga' => 0.0,
        ];

        $pasienCache = [];

        $this->info($dryRun ? 'DRY RUN — tidak ada data yang ditulis.' : 'Memulai migrasi imunisasi lama...');

        foreach ($registrations as $registration) {
            $baby = $registration->baby;

            if (!$baby) {
                $this->warn("Registrasi #{$registration->id} dilewati: data bayi tidak ditemukan.");
                $stats['skip']++;
                continue;
            }

            $existingVisit = Visit::where('legacy_registration_id', $registration->id)->first();
            if ($existingVisit) {
                $this->line("Registrasi #{$registration->id} sudah dimigrasikan (visit #{$existingVisit->id}).");
                $stats['skip']++;

                if (!$dryRun) {
                    $registration->update(['migrated_at' => now()]);
                }
                continue;
            }

            $pasien = $this->resolvePasien($baby, $dryRun, $stats, $pasienCache);
            if (!$pasien) {
                $this->warn("Registrasi #{$registration->id} dilewati: pasien tidak dapat dibuat.");
                $stats['skip']++;
                continue;
            }

            $vaccines = $registration->vaccines;
            $total = (float) $vaccines->sum(fn ($vaccine) => (float) ($vaccine->harga ?? 0));
            $vaksinList = $vaccines->pluck('jenis_vaksin')->filter()->implode(', ');
            $tanggalPeriksa = $registration->waktu_selesai
                ? Carbon::parse($registration->waktu_selesai)
                : Carbon::parse($registration->tanggal_registrasi)->setTime(8, 0);
            $status = $registration->status === 'completed' ? 'completed' : 'pending';
            $petugas = $registration->petugasVaksinasi ?? $registration->petugasRegistrasi;
            $namaPetugas = $petugas?->username ?? $petugas?->name ?? 'Sistem';

            $stats['visit_baru']++;
            $stats['pemeriksaan_baru']++;
            $stats['record_vaksin'] += $vaccines->count();
            $stats['total_harga'] += $total;

            if ($dryRun) {
                $this->line(sprintf(
                    'Registrasi #%d → pasien %s, %d vaksin, Rp%s',
                    $registration->id,
                    $pasien->nama,
                    $vaccines->count(),
                    number_format($total, 0, ',', '.')
                ));
                continue;
            }

            DB::transaction(function () use (
                $registration,
                $pasien,
                $vaccines,
                $total,
                $vaksinList,
                $tanggalPeriksa,
                $status,
                $petugas,
                $namaPetugas,
                &$stats
            ) {
                $visit = Visit::create([
                    'legacy_registration_id' => $registration->id,
                    'patient_id' => $pasien->id,
                    'bidan_id' => $petugas?->id,
                    'jenis_kunjungan' => 'imunisasi',
                    'waktu_datang' => $tanggalPeriksa,
                    'waktu_selesai' => $status === 'completed' ? $tanggalPeriksa : null,
                    'catatan_singkat' => 'Migrasi registrasi imunisasi #' . $registration->id,
                    'status' => $status === 'completed' ? 'completed' : 'waiting',
                ]);

                $pemeriksaan = new Pemeriksaan();
                $pemeriksaan->id_pemeriksaan = sprintf('LEG-IMU-%06d', $registration->id);
                $pemeriksaan->visit_id = $visit->id;
                $pemeriksaan->id_pasien = $pasien->id;
                $pemeriksaan->jenis_kunjungan = 'imunisasi';
                $pemeriksaan->tanggal_periksa = $tanggalPeriksa;
                $pemeriksaan->tensi = '-';
                $pemeriksaan->suhu = 0;
                $pemeriksaan->umur = $pasien->umur;
                $pemeriksaan->tinggi_badan = 0;
                $pemeriksaan->berat_badan = 0;
                $pemeriksaan->nama_pemeriksa = $namaPetugas;
                $pemeriksaan->diagnosa = $vaksinList !== '' ? 'Imunisasi: ' . $vaksinList : 'Imunisasi';
                $pemeriksaan->tindakan = $vaksinList !== '' ? 'Vaksinasi: ' . $vaksinList : 'Vaksinasi';
                $pemeriksaan->total_harga = $total;
                $pemeriksaan->status = $status;
                $pemeriksaan->save();

                foreach ($vaccines as $vaccine) {
                    ImmunizationRecord::create([
                        'visit_id' => $visit->id,
                        'jenis_imunisasi' => $vaccine->jenis_vaksin,
                        'dosis_ke' => (int) ($vaccine->dosis_ke ?? 1),
                        'lokasi_suntik' => $vaccine->lokasi_suntik,
                        'catatan_reaksi' => $vaccine->catatan,
                        'harga' => $vaccine->harga,
                    ]);
                }

                $registration->update(['migrated_at' => now()]);
            });

            $this->line("Registrasi #{$registration->id} berhasil dimigrasikan.");
        }

        $this->newLine();
        $this->table(
            ['Metrik', 'Jumlah'],
            [
                ['Pasien baru', $stats['pasien_baru']],
                ['Pasien ditautkan', $stats['pasien_linked']],
                ['Visit baru', $stats['visit_baru']],
                ['Pemeriksaan baru', $stats['pemeriksaan_baru']],
                ['Record vaksin', $stats['record_vaksin']],
                ['Dilewati', $stats['skip']],
                ['Total harga', 'Rp' . number_format($stats['total_harga'], 0, ',', '.')],
            ]
        );

        if ($dryRun) {
            $this->info('Dry run selesai. Jalankan tanpa --dry-run untuk menyimpan.');
        } else {
            $this->info('Migrasi imunisasi lama selesai.');
        }

        return self::SUCCESS;
    }

    private function resolvePasien($baby, bool $dryRun, array &$stats, array &$pasienCache): ?Pasien
    {
        if (isset($pasienCache[$baby->id])) {
            return $pasienCache[$baby->id];
        }

        $pasien = Pasien::where('legacy_baby_id', $baby->id)->first();

        if (!$pasien && !empty($baby->nik_hash)) {
            $pasien = Pasien::where('nik_hash', $baby->nik_hash)->first();
            if ($pasien) {
                $stats['pasien_linked']++;
                if (!$dryRun) {
                    $pasien->update([
                        'legacy_baby_id' => $baby->id,
                        'nama_ibu' => $pasien->nama_ibu ?: $baby->nama_ibu,
                        'nama_ayah' => $pasien->nama_ayah ?: $baby->nama_ayah,
                    ]);
                }
                return $pasienCache[$baby->id] = $pasien;
            }
        }

        if ($pasien) {
            return $pasienCache[$baby->id] = $pasien;
        }

        $stats['pasien_baru']++;

        $attributes = [
            'legacy_baby_id' => $baby->id,
            'nama' => $baby->nama_bayi,
            'nama_kk' => $baby->nama_ayah ?: $baby->nama_ibu,
            'nama_ibu' => $baby->nama_ibu,
            'nama_ayah' => $baby->nama_ayah,
            'nik' => $baby->nik,
            'alamat' => $baby->alamat ?: '-',
            'dukuh' => $baby->dukuh,
            'rt' => $baby->rt,
            'rw' => $baby->rw,
            'no_telp' => $baby->no_telp ?: '-',
            'tanggal_lahir' => $baby->tanggal_lahir,
            'jenis_kelamin' => $baby->jenis_kelamin,
        ];

        if ($dryRun) {
            $pasien = new Pasien($attributes);
            $pasien->id = -$baby->id;

            return $pasienCache[$baby->id] = $pasien;
        }

        return $pasienCache[$baby->id] = Pasien::create($attributes);
    }
}
