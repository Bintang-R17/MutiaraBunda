<?php

namespace App\Services\Pemeriksaan;

use App\Models\ChildRecord;
use App\Models\GeneralRecord;
use App\Models\ImmunizationRecord;
use App\Models\KbRecord;
use App\Models\ObatPemeriksaan;
use App\Models\Pasien;
use App\Models\Pemeriksaan;
use App\Models\PregnancyRecord;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PemeriksaanWorkflowService
{
    /**
     * Register pemeriksaan baru beserta visit dan record spesifiknya.
     */
    public function register(array $validated, int $userId): Pemeriksaan
    {
        return DB::transaction(function () use ($validated, $userId) {
            $pasien = Pasien::lockForUpdate()->findOrFail($validated['id_pasien']);

            $umur = 0;
            if ($pasien->tanggal_lahir) {
                try {
                    $umur = Carbon::parse($pasien->tanggal_lahir)->age;
                } catch (\Exception) {
                    $umur = 0;
                }
            }

            $maxRetries = 5;
            $idPemeriksaan = null;

            for ($i = 0; $i < $maxRetries; $i++) {
                try {
                    $idPemeriksaan = $this->generateIdPemeriksaan();
                    break;
                } catch (\Exception $e) {
                    if ($i === $maxRetries - 1) {
                        throw new \Exception('Gagal generate ID Pemeriksaan setelah ' . $maxRetries . ' percobaan: ' . $e->getMessage());
                    }
                    usleep(100000);
                }
            }

            $pemeriksaan = new Pemeriksaan();
            $pemeriksaan->id_pemeriksaan = $idPemeriksaan;
            $pemeriksaan->id_pasien = $pasien->id;
            $pemeriksaan->jenis_kunjungan = $validated['jenis_kunjungan'];
            $pemeriksaan->tanggal_periksa = now();
            $pemeriksaan->diagnosa = trim($validated['diagnosa']);
            $pemeriksaan->tensi = $this->dashOrFallback($validated['tensi'] ?? null, '-');
            $pemeriksaan->suhu = $this->numericOrFallback($validated['suhu'] ?? null, 0);
            $pemeriksaan->umur = $umur;
            $pemeriksaan->tinggi_badan = $this->numericOrFallback($validated['tinggi_badan'] ?? null, 0);
            $pemeriksaan->berat_badan = $this->numericOrFallback($validated['berat_badan'] ?? null, 0);
            $pemeriksaan->nama_pemeriksa = trim($validated['nama_pemeriksa']);
            $pemeriksaan->tindakan = '-';
            $pemeriksaan->total_harga = 0;
            $pemeriksaan->status = 'pending';
            $pemeriksaan->save();

            $visit = Visit::create([
                'patient_id' => $pasien->id,
                'bidan_id' => $userId,
                'jenis_kunjungan' => $validated['jenis_kunjungan'],
                'waktu_datang' => now(),
                'status' => 'waiting',
            ]);

            $pemeriksaan->visit_id = $visit->id;
            $pemeriksaan->save();

            $this->saveVisitRecord($visit, $validated['jenis_kunjungan'], $validated);

            return $pemeriksaan;
        });
    }

    /**
     * Selesaikan pemeriksaan standar dari form edit.
     */
    public function finalize(Pemeriksaan $pemeriksaan, array $validated): void
    {
        DB::transaction(function () use ($pemeriksaan, $validated) {
            $pemeriksaan->update([
                'tindakan' => $validated['tindakan'],
                'total_harga' => $validated['total_harga'],
                'status' => 'completed',
            ]);

            $visit = $pemeriksaan->visit;

            if ($visit && $visit->jenis_kunjungan === 'imunisasi' && array_key_exists('vaccines', $validated)) {
                $total = $this->syncImmunizationRecords($visit, $this->normalizeVaccines($validated));
                $pemeriksaan->update(['total_harga' => $total]);
            }

            if ($visit) {
                $visit->update([
                    'status' => 'completed',
                    'waktu_selesai' => $visit->waktu_selesai ?? now(),
                ]);
            }

            $this->syncObatPemeriksaan($pemeriksaan, $validated['obat'] ?? []);
        });
    }

    /**
     * Lengkapi data post-pemeriksaan fisik secara transaksional.
     */
    public function complete(Pemeriksaan $pemeriksaan, array $validated): void
    {
        DB::transaction(function () use ($pemeriksaan, $validated) {
            $pemeriksaan->update([
                'diagnosa' => $validated['diagnosa'],
                'tindakan' => $validated['tindakan'] ?? null,
                'catatan_medis' => $validated['catatan_medis'] ?? null,
                'total_harga' => $validated['total_harga'],
                'status' => 'completed',
            ]);

            $visit = null;
            if (!empty($pemeriksaan->visit_id)) {
                $visit = Visit::with('pregnancyRecord')->find($pemeriksaan->visit_id);
            }

            if (!$visit) {
                $visit = Visit::with('pregnancyRecord')
                    ->where('patient_id', $pemeriksaan->id_pasien)
                    ->whereDate('waktu_datang', $pemeriksaan->tanggal_periksa)
                    ->orderByDesc('waktu_datang')
                    ->first();
            }

            if ($visit && $visit->jenis_kunjungan === 'imunisasi' && array_key_exists('vaccines', $validated)) {
                $total = $this->syncImmunizationRecords($visit, $this->normalizeVaccines($validated));
                $pemeriksaan->update(['total_harga' => $total]);
            }

            if ($visit) {
                $visit->update([
                    'status' => 'completed',
                    'waktu_selesai' => $visit->waktu_selesai ?? now(),
                ]);
            }

            if ($visit && $visit->jenis_kunjungan === 'hamil') {
                $pregnancyRecord = $visit->pregnancyRecord;
                if ($pregnancyRecord) {
                    $hphtInput = $this->normalizeDashToNull($validated['hpht'] ?? null);
                    $hpht = $hphtInput ? Carbon::parse($hphtInput)->format('Y-m-d') : $pregnancyRecord->hpht;
                    $hpl = !empty($hpht)
                        ? Carbon::parse($hpht)->addDays(280)->format('Y-m-d')
                        : $pregnancyRecord->hpl;

                    $usiaKehamilan = $this->numericOrNull($validated['usia_kehamilan'] ?? null);
                    if ($usiaKehamilan === null && !empty($hpht)) {
                        $usiaKehamilan = (int) floor(Carbon::parse($hpht)->diffInDays(now()) / 7);
                    }

                    $pregnancyRecord->update([
                        'hpht' => $hpht,
                        'hpl' => $hpl,
                        'usia_kehamilan' => $usiaKehamilan !== null ? (int) $usiaKehamilan : $pregnancyRecord->usia_kehamilan,
                        'lila' => $this->numericOrNull($validated['lila'] ?? null) ?? $pregnancyRecord->lila,
                        'tinggi_fundus' => $this->numericOrNull($validated['tinggi_fundus'] ?? null),
                        'djj' => $this->dashOrFallback($validated['djj'] ?? null, $pregnancyRecord->djj ?? '-'),
                        'tekanan_darah' => $this->dashOrFallback($pemeriksaan->tensi, '-'),
                        'berat_badan' => $this->numericOrFallback($pemeriksaan->berat_badan, 0),
                        'tindakan_saran' => $this->dashOrFallback($validated['tindakan_saran'] ?? null, '-'),
                    ]);
                } else {
                    $latestRecord = $this->getLatestPregnancyRecord((int) $visit->patient_id);
                    $hphtInput = $this->normalizeDashToNull($validated['hpht'] ?? null);
                    $hpht = $hphtInput ? Carbon::parse($hphtInput)->format('Y-m-d') : ($latestRecord?->hpht ? Carbon::parse($latestRecord->hpht)->format('Y-m-d') : null);
                    $hpl = !empty($hpht)
                        ? Carbon::parse($hpht)->addDays(280)->format('Y-m-d')
                        : ($latestRecord?->hpl ? Carbon::parse($latestRecord->hpl)->format('Y-m-d') : null);

                    $usiaKehamilan = $this->numericOrNull($validated['usia_kehamilan'] ?? null);
                    if ($usiaKehamilan === null && !empty($hpht)) {
                        $usiaKehamilan = (int) floor(Carbon::parse($hpht)->diffInDays(now()) / 7);
                    }

                    PregnancyRecord::create([
                        'visit_id' => $visit->id,
                        'kunjungan_ke' => $this->countPregnancyVisits((int) $visit->patient_id) + 1,
                        'hpht' => $hpht,
                        'hpl' => $hpl,
                        'usia_kehamilan' => $usiaKehamilan !== null ? (int) $usiaKehamilan : ($latestRecord?->usia_kehamilan ?? 0),
                        'tekanan_darah' => $this->dashOrFallback($pemeriksaan->tensi, '-'),
                        'berat_badan' => $this->numericOrFallback($pemeriksaan->berat_badan, 0),
                        'lila' => $this->numericOrNull($validated['lila'] ?? null) ?? $latestRecord?->lila,
                        'tinggi_fundus' => $this->numericOrNull($validated['tinggi_fundus'] ?? null),
                        'djj' => $this->dashOrFallback($validated['djj'] ?? null, '-'),
                        'keluhan_utama' => $validated['diagnosa'],
                        'tindakan_saran' => $this->dashOrFallback($validated['tindakan_saran'] ?? null, '-'),
                    ]);
                }
            }

            $this->syncObatPemeriksaan($pemeriksaan, $validated['obat'] ?? []);
        });
    }

    private function saveVisitRecord(Visit $visit, string $jenis, array $data): void
    {
        switch ($jenis) {
            case 'hamil':
                $existingPregnancyCount = $this->countPregnancyVisits((int) $visit->patient_id);
                $isFirstAncVisit = $existingPregnancyCount === 0;
                $latestRecord = $this->getLatestPregnancyRecord((int) $visit->patient_id);

                $hphtInput = $this->normalizeDashToNull($data['hpht'] ?? null);
                $hpht = $isFirstAncVisit
                    ? ($hphtInput ?: $this->getLatestActivePregnancyHpht((int) $visit->patient_id))
                    : ($latestRecord?->hpht ?: $hphtInput ?: $this->getLatestActivePregnancyHpht((int) $visit->patient_id));

                $hplInput = $this->normalizeDashToNull($data['hpl'] ?? null);
                $hpl = $hplInput ?: (!empty($hpht)
                    ? Carbon::parse($hpht)->addDays(280)->format('Y-m-d')
                    : ($latestRecord?->hpl ? Carbon::parse($latestRecord->hpl)->format('Y-m-d') : null));

                $usiaKehamilan = $this->numericOrNull($data['usia_kehamilan'] ?? null);
                if ($usiaKehamilan === null && !empty($hpht)) {
                    $usiaKehamilan = (int) floor(Carbon::parse($hpht)->diffInDays(now()) / 7);
                }

                if ($usiaKehamilan === null && $latestRecord?->usia_kehamilan !== null) {
                    $usiaKehamilan = (int) $latestRecord->usia_kehamilan;
                }

                if ($usiaKehamilan === null) {
                    $usiaKehamilan = 0;
                }

                $gpaStr = ((int)($data['g_preg'] ?? 0)) . '/' . ((int)($data['p_preg'] ?? 0)) . '/' . ((int)($data['a_preg'] ?? 0));

                PregnancyRecord::create([
                    'visit_id' => $visit->id,
                    'kunjungan_ke' => $existingPregnancyCount + 1,
                    'hpht' => $hpht,
                    'hpl' => $hpl,
                    'gpa' => $gpaStr,
                    'usia_kehamilan' => (int) $usiaKehamilan,
                    'tekanan_darah' => $this->dashOrFallback($data['tensi'] ?? null, '-'),
                    'berat_badan' => $this->numericOrFallback($data['berat_badan'] ?? null, 0),
                    'lila' => $this->numericOrNull($data['lila'] ?? null),
                    'tinggi_fundus' => $this->numericOrNull($data['tinggi_fundus'] ?? null),
                    'djj' => $this->dashOrFallback($data['djj'] ?? null, '-'),
                    'keluhan_utama' => $data['diagnosa'],
                    'tindakan_saran' => '-',
                ]);
                break;

            case 'anak':
                ChildRecord::create([
                    'visit_id' => $visit->id,
                    'berat_badan' => $this->numericOrFallback($data['berat_badan'] ?? null, 0),
                    'tinggi_badan' => $this->numericOrFallback($data['tinggi_badan'] ?? null, 0),
                    'suhu_tubuh' => $this->numericOrNull($data['suhu'] ?? null),
                ]);
                break;

            case 'imunisasi':
                foreach ($this->normalizeVaccines($data) as $vaccine) {
                    ImmunizationRecord::create([
                        'visit_id' => $visit->id,
                        'jenis_imunisasi' => $vaccine['jenis_imunisasi'],
                        'dosis_ke' => (int) $vaccine['dosis_ke'],
                        'lokasi_suntik' => $vaccine['lokasi_suntik'] ?? null,
                        'catatan_reaksi' => $vaccine['catatan_reaksi'] ?? null,
                        'harga' => $vaccine['harga'] ?? null,
                    ]);
                }
                break;

            case 'umum':
                GeneralRecord::create([
                    'visit_id' => $visit->id,
                    'keluhan' => $data['diagnosa'],
                    'pemeriksaan_singkat' => 'Tensi: ' . $this->dashOrFallback($data['tensi'] ?? null, '-') . ', Suhu: ' . $this->dashOrFallback($data['suhu'] ?? null, '-') . '°C',
                    'tindakan' => 'Pemeriksaan umum',
                    'saran' => null,
                ]);
                break;

            case 'kb':
                KbRecord::create([
                    'visit_id' => $visit->id,
                    'metode_kb' => $data['metode_kb'],
                    'jenis_detail' => $data['jenis_detail'] ?? null,
                    'jumlah_anak_laki' => $data['jumlah_anak_laki'],
                    'jumlah_anak_perempuan' => $data['jumlah_anak_perempuan'],
                    'catatan' => null,
                ]);
                break;
        }
    }

    /**
     * Ambil HPHT terbaru untuk kehamilan aktif pasien.
     */
    private function getLatestActivePregnancyHpht(int $patientId): ?string
    {
        return PregnancyRecord::query()
            ->join('visits', 'visits.id', '=', 'pregnancy_records.visit_id')
            ->where('visits.patient_id', $patientId)
            ->where('visits.jenis_kunjungan', 'hamil')
            ->where('visits.waktu_datang', '>=', now()->subDays(320))
            ->whereNotNull('pregnancy_records.hpht')
            ->orderByDesc('visits.waktu_datang')
            ->value('pregnancy_records.hpht');
    }

    private function countPregnancyVisits(int $patientId): int
    {
        return Visit::query()
            ->where('patient_id', $patientId)
            ->where('jenis_kunjungan', 'hamil')
            ->whereHas('pregnancyRecord')
            ->count();
    }

    private function getLatestPregnancyRecord(int $patientId): ?PregnancyRecord
    {
        return PregnancyRecord::query()
            ->join('visits', 'visits.id', '=', 'pregnancy_records.visit_id')
            ->where('visits.patient_id', $patientId)
            ->where('visits.jenis_kunjungan', 'hamil')
            ->select('pregnancy_records.*')
            ->orderByDesc('visits.waktu_datang')
            ->first();
    }

    private function normalizeDashToNull(mixed $value): mixed
    {
        if ($value === null) {
            return null;
        }

        if (is_string($value)) {
            $trimmed = trim($value);
            if ($trimmed === '' || $trimmed === '-') {
                return null;
            }

            return $trimmed;
        }

        return $value;
    }

    private function numericOrNull(mixed $value): ?float
    {
        $normalized = $this->normalizeDashToNull($value);
        if ($normalized === null) {
            return null;
        }

        return is_numeric($normalized) ? (float) $normalized : null;
    }

    private function numericOrFallback(mixed $value, int|float $fallback): int|float
    {
        $normalized = $this->numericOrNull($value);

        return $normalized ?? $fallback;
    }

    private function dashOrFallback(mixed $value, string $fallback): string
    {
        $normalized = $this->normalizeDashToNull($value);

        return $normalized === null ? $fallback : (string) $normalized;
    }

    /**
     * Generate ID Pemeriksaan dengan format MB-ddmmyyyy-001.
     */
    private function generateIdPemeriksaan(): string
    {
        $dateFormat = now()->format('dmY');
        $prefix = 'MB-' . $dateFormat . '-';

        if (strlen($prefix) !== 12) {
            throw new \Exception('Format prefix ID tidak valid: ' . $prefix);
        }

        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();

        $lastPemeriksaan = Pemeriksaan::where('id_pemeriksaan', 'LIKE', $prefix . '%')
            ->whereBetween('tanggal_periksa', [$todayStart, $todayEnd])
            ->orderBy('id_pemeriksaan', 'desc')
            ->lockForUpdate()
            ->first();

        if ($lastPemeriksaan) {
            $lastPart = substr($lastPemeriksaan->id_pemeriksaan, -3);
            if (!is_numeric($lastPart)) {
                throw new \Exception('Format nomor sequence tidak valid pada ID: ' . $lastPemeriksaan->id_pemeriksaan);
            }

            $newNumber = ((int) $lastPart) + 1;
            if ($newNumber > 999) {
                throw new \Exception('Batas maksimal pemeriksaan per hari tercapai (999 pemeriksaan)');
            }
        } else {
            $newNumber = 1;
        }

        $newId = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        if (strlen($newId) !== 15) {
            throw new \Exception('Panjang ID tidak valid: ' . $newId . ' (expected 15, got ' . strlen($newId) . ')');
        }

        $maxAttempts = 50;
        $attempt = 0;

        while (Pemeriksaan::where('id_pemeriksaan', $newId)->exists() && $attempt < $maxAttempts) {
            $newNumber++;

            if ($newNumber > 999) {
                throw new \Exception('Batas maksimal pemeriksaan per hari tercapai');
            }

            $newId = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
            $attempt++;
        }

        if ($attempt >= $maxAttempts) {
            throw new \Exception('Gagal generate ID unik setelah ' . $maxAttempts . ' percobaan. Possible data corruption.');
        }

        Log::info('Generated ID Pemeriksaan', [
            'id' => $newId,
            'date' => $dateFormat,
            'sequence' => $newNumber,
            'attempts' => $attempt,
        ]);

        return $newId;
    }

    /**
     * Normalisasi data vaksin dari form baru maupun form lama.
     */
    private function normalizeVaccines(array $data): array
    {
        $vaccines = $data['vaccines'] ?? [];

        if (empty($vaccines) && !empty($data['jenis_imunisasi'])) {
            $vaccines = [[
                'jenis_imunisasi' => $data['jenis_imunisasi'],
                'dosis_ke' => $data['dosis_ke'] ?? 1,
                'lokasi_suntik' => $data['lokasi_suntik'] ?? null,
                'catatan_reaksi' => $data['catatan_reaksi'] ?? null,
                'harga' => $data['harga'] ?? null,
            ]];
        }

        return array_values(array_filter($vaccines, function ($vaccine) {
            return is_array($vaccine) && !empty($vaccine['jenis_imunisasi']);
        }));
    }

    /**
     * Sinkronisasi record vaksin untuk satu kunjungan imunisasi.
     */
    private function syncImmunizationRecords(Visit $visit, array $vaccines): float
    {
        $keptIds = [];
        $total = 0.0;

        foreach ($vaccines as $vaccine) {
            $harga = (float) ($vaccine['harga'] ?? 0);
            $total += $harga;

            $record = null;
            if (!empty($vaccine['id'])) {
                $record = ImmunizationRecord::where('visit_id', $visit->id)
                    ->whereKey($vaccine['id'])
                    ->first();
            }

            $payload = [
                'jenis_imunisasi' => $vaccine['jenis_imunisasi'],
                'dosis_ke' => (int) ($vaccine['dosis_ke'] ?? 1),
                'lokasi_suntik' => $vaccine['lokasi_suntik'] ?? null,
                'catatan_reaksi' => $vaccine['catatan_reaksi'] ?? null,
                'harga' => $harga,
            ];

            if ($record) {
                $record->update($payload);
                $keptIds[] = $record->id;
            } else {
                $record = ImmunizationRecord::create($payload + ['visit_id' => $visit->id]);
                $keptIds[] = $record->id;
            }
        }

        $deleteQuery = ImmunizationRecord::where('visit_id', $visit->id);
        if (!empty($keptIds)) {
            $deleteQuery->whereNotIn('id', $keptIds);
        }
        $deleteQuery->delete();

        return $total;
    }

    /**
     * Sinkronisasi item obat untuk satu pemeriksaan.
     */
    private function syncObatPemeriksaan(Pemeriksaan $pemeriksaan, array $obatList): void
    {
        ObatPemeriksaan::where('tambah_data_id', $pemeriksaan->id_pemeriksaan)->delete();

        foreach ($obatList as $obatData) {
            if (empty($obatData['id_obat'])) {
                continue;
            }

            ObatPemeriksaan::create([
                'tambah_data_id' => $pemeriksaan->id_pemeriksaan,
                'id_obat' => $obatData['id_obat'],
                'jumlah' => $obatData['jumlah'] ?? 1,
                'subtotal' => 0,
            ]);
        }
    }
}
