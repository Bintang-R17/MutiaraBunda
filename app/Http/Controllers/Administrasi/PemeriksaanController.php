<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;

use App\Models\Pemeriksaan;
use App\Models\Visit;
use App\Models\PregnancyRecord;
use App\Models\ChildRecord;
use App\Models\ImmunizationRecord;
use App\Models\GeneralRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PemeriksaanController extends Controller
{
    // Menampilkan semua data pemeriksaan
    public function index()
    {
        $data = \App\Models\Pemeriksaan::with('pasien')->orderBy('tanggal_periksa', 'desc')->paginate(10);
        return view('Receptionist.pemeriksaan.index', compact('data'));
    }

    // Form pendaftaran pemeriksaan
    public function create()
    {
        return view('Receptionist.pemeriksaan.create');
    }

    // Proses simpan pendaftaran pemeriksaan
    public function store(Request $request)
    {
        // Validasi input dengan pesan error custom
        $validated = $request->validate([
            'id_pasien'      => 'required|integer|exists:pasien,id',
            'jenis_kunjungan' => 'required|in:umum,hamil,anak,imunisasi,kb',
            'diagnosa'       => 'required|string|max:500|min:3',
            'tensi'          => 'nullable|string|max:20',
            'suhu'           => 'nullable|numeric|min:0|max:50',
            'tinggi_badan'   => 'nullable|numeric|min:0|max:300',
            'berat_badan'    => 'nullable|numeric|min:0|max:500',
            'nama_pemeriksa' => 'required|string|max:100|min:3',
            
            // Validasi kondisional untuk jenis kunjungan
            'hpht'                => 'nullable|date',
            'usia_kehamilan'      => 'required_if:jenis_kunjungan,hamil|nullable|integer|min:1|max:42',
            'lila'                => 'required_if:jenis_kunjungan,hamil|nullable|numeric|min:10|max:50',
            'tinggi_fundus'       => 'nullable|numeric|min:0',
            
            'keluhan_anak'        => 'nullable|string',
            
            'jenis_imunisasi'     => 'required_if:jenis_kunjungan,imunisasi|nullable|string',
            'dosis_ke'            => 'required_if:jenis_kunjungan,imunisasi|nullable|integer|min:1',
            'lokasi_suntik'       => 'nullable|string',
            'catatan_reaksi'      => 'nullable|string',
            'metode_kb' => 'required_if:jenis_kunjungan,kb|nullable|string',
            'jumlah_anak_laki' => 'required_if:jenis_kunjungan,kb|nullable|integer|min:0',
            'jumlah_anak_perempuan' => 'required_if:jenis_kunjungan,kb|nullable|integer|min:0',
        ], [
            'id_pasien.required' => 'Pasien harus dipilih',
            'id_pasien.exists' => 'Pasien tidak ditemukan di database',
            'jenis_kunjungan.required' => 'Jenis kunjungan harus dipilih',
            'diagnosa.required' => 'Diagnosa wajib diisi',
            'diagnosa.min' => 'Diagnosa minimal 3 karakter',
            'suhu.min' => 'Suhu tidak boleh negatif',
            'suhu.max' => 'Suhu maksimal 50°C',
            'tinggi_badan.max' => 'Tinggi badan maksimal 300 cm',
            'berat_badan.max' => 'Berat badan maksimal 500 kg',
            'nama_pemeriksa.min' => 'Nama pemeriksa minimal 3 karakter',
            
            'jenis_imunisasi.required_if' => 'Jenis imunisasi wajib dipilih',
            'dosis_ke.required_if' => 'Dosis ke- wajib diisi',
        ]);

        try {
            // Gunakan Database Transaction untuk atomic operation
            return DB::transaction(function () use ($request, $validated) {
                // Ambil data pasien untuk hitung umur
                $pasien = \App\Models\Pasien::lockForUpdate()->findOrFail($request->id_pasien);
                
                // Hitung umur dari tanggal lahir
                $umur = 0;
                if ($pasien->tanggal_lahir) {
                    try {
                        $tanggalLahir = \Carbon\Carbon::parse($pasien->tanggal_lahir);
                        $umur = $tanggalLahir->age;
                    } catch (\Exception $e) {
                        // Jika gagal parse, set umur = 0
                        $umur = 0;
                    }
                }

                // Generate ID Pemeriksaan dengan retry mechanism
                $maxRetries = 5;
                $idPemeriksaan = null;
                
                for ($i = 0; $i < $maxRetries; $i++) {
                    try {
                        $idPemeriksaan = $this->generateIdPemeriksaan();
                        break; // Berhasil generate, keluar dari loop
                    } catch (\Exception $e) {
                        if ($i === $maxRetries - 1) {
                            throw new \Exception('Gagal generate ID Pemeriksaan setelah ' . $maxRetries . ' percobaan: ' . $e->getMessage());
                        }
                        usleep(100000); // Tunggu 100ms sebelum retry
                    }
                }

                // 1. SIMPAN PEMERIKSAAN (untuk backward compatibility)
                $pemeriksaan = new \App\Models\Pemeriksaan();
                $pemeriksaan->id_pemeriksaan = $idPemeriksaan;
                $pemeriksaan->id_pasien = $pasien->id;
                $pemeriksaan->tanggal_periksa = now();
                $pemeriksaan->diagnosa = trim($validated['diagnosa']);
                $pemeriksaan->tensi = !empty($validated['tensi']) ? trim($validated['tensi']) : '-';
                $pemeriksaan->suhu = $validated['suhu'] ?? 0;
                $pemeriksaan->umur = $umur;
                $pemeriksaan->tinggi_badan = $validated['tinggi_badan'] ?? 0;
                $pemeriksaan->berat_badan = $validated['berat_badan'] ?? 0;
                $pemeriksaan->nama_pemeriksa = trim($validated['nama_pemeriksa']);
                $pemeriksaan->tindakan = '-';
                $pemeriksaan->total_harga = 0;
                $pemeriksaan->status = 'pending';
                
                $pemeriksaan->save();

                // 2. SIMPAN VISIT (sistem bidan baru)
                $visit = Visit::create([
                    'patient_id' => $pasien->id,
                    'bidan_id' => auth()->id(),
                    'jenis_kunjungan' => $validated['jenis_kunjungan'],
                    'waktu_datang' => now(),
                    'status' => 'waiting',
                ]);

                // 2.1. LINK VISIT KE PEMERIKSAAN
                $pemeriksaan->visit_id = $visit->id;
                $pemeriksaan->save();

                // 3. SIMPAN RECORD SPESIFIK SESUAI JENIS KUNJUNGAN
                $this->saveVisitRecord($visit, $validated['jenis_kunjungan'], $validated);

                // Redirect ke halaman print setelah berhasil menyimpan
                return redirect()->route('administrasi.pemeriksaan.print', $pemeriksaan->id_pemeriksaan)
                    ->with('success', 'Pendaftaran pemeriksaan berhasil! ID: ' . $idPemeriksaan);
            });
        } catch (\Illuminate\Database\QueryException $e) {
            // Handle database errors
            if ($e->errorInfo[1] == 1062) { // Duplicate entry
                return back()->withInput()
                    ->with('error', 'ID Pemeriksaan duplikat terdeteksi. Silakan coba lagi.');
            }
            return back()->withInput()
                ->with('error', 'Database error: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Handle general errors
            return back()->withInput()
                ->with('error', 'Gagal menyimpan pemeriksaan: ' . $e->getMessage());
        }
    }

    /**
     * Helper: Save specific visit record based on jenis kunjungan
     */
    private function saveVisitRecord(Visit $visit, string $jenis, array $data)
    {
        switch ($jenis) {
            case 'hamil':
                // HPHT cukup diinput sekali di awal kehamilan.
                // Jika kosong pada kunjungan berikutnya, pakai HPHT terakhir dari kehamilan aktif pasien.
                $hpht = $data['hpht'] ?? null;
                if (empty($hpht)) {
                    $hpht = $this->getLatestActivePregnancyHpht((int) $visit->patient_id);
                }

                PregnancyRecord::create([
                    'visit_id' => $visit->id,
                    'hpht' => $hpht,
                    'usia_kehamilan' => $data['usia_kehamilan'],
                    'tekanan_darah' => $data['tensi'] ?? '-',
                    'berat_badan' => $data['berat_badan'] ?? 0,
                    'lila' => $data['lila'] ?? null,
                    'tinggi_fundus' => $data['tinggi_fundus'] ?? null,
                    'keluhan_utama' => $data['diagnosa'], // Gunakan keluhan dari form utama
                    'tindakan_saran' => null, // Akan diisi setelah pemeriksaan bidan
                ]);
                break;

            case 'anak':
                ChildRecord::create([
                    'visit_id' => $visit->id,
                    'berat_badan' => $data['berat_badan'] ?? 0,
                    'tinggi_badan' => $data['tinggi_badan'] ?? 0,
                    'suhu_tubuh' => $data['suhu'] ?? null,  // Gunakan suhu dari form utama
                ]);
                break;

            case 'imunisasi':
                ImmunizationRecord::create([
                    'visit_id' => $visit->id,
                    'jenis_imunisasi' => $data['jenis_imunisasi'],
                    'dosis_ke' => $data['dosis_ke'],
                    'lokasi_suntik' => $data['lokasi_suntik'] ?? null,
                    'catatan_reaksi' => $data['catatan_reaksi'] ?? null,
                ]);
                break;

            case 'umum':
                GeneralRecord::create([
                    'visit_id' => $visit->id,
                    'keluhan' => $data['diagnosa'],
                    'pemeriksaan_singkat' => 'Tensi: ' . ($data['tensi'] ?? '-') . ', Suhu: ' . ($data['suhu'] ?? '-') . '°C',
                    'tindakan' => 'Pemeriksaan umum',
                    'saran' => null,
                ]);
                break;
            case 'kb':
                \App\Models\KbRecord::create([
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
     * Batas 320 hari untuk mencegah membawa HPHT dari kehamilan lama.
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

    /**
     * Generate ID Pemeriksaan dengan format MB-ddmmyyyy-001
     * Counter reset setiap hari
     * Contoh: MB-02022026-001, MB-02022026-002, dst
     * 
     * @return string Generated unique ID
     * @throws \Exception if unable to generate unique ID
     */
    private function generateIdPemeriksaan()
    {
        // Format tanggal: ddmmyyyy
        $dateFormat = now()->format('dmY');
        $prefix = 'MB-' . $dateFormat . '-';

        // Validasi prefix length (harus pas)
        if (strlen($prefix) !== 12) { // MB-06022026- = 12 chars
            throw new \Exception('Format prefix ID tidak valid: ' . $prefix);
        }

        // Cari pemeriksaan terakhir hari ini dengan database lock
        $todayStart = now()->startOfDay();
        $todayEnd = now()->endOfDay();
        
        // Gunakan lockForUpdate untuk mencegah race condition
        $lastPemeriksaan = \App\Models\Pemeriksaan::where('id_pemeriksaan', 'LIKE', $prefix . '%')
            ->whereBetween('tanggal_periksa', [$todayStart, $todayEnd])
            ->orderBy('id_pemeriksaan', 'desc')
            ->lockForUpdate()
            ->first();

        if ($lastPemeriksaan) {
            // Extract nomor dari ID terakhir (MB-02022026-001 -> 001)
            $lastPart = substr($lastPemeriksaan->id_pemeriksaan, -3);
            
            // Validasi format nomor
            if (!is_numeric($lastPart)) {
                throw new \Exception('Format nomor sequence tidak valid pada ID: ' . $lastPemeriksaan->id_pemeriksaan);
            }
            
            $lastNumber = (int) $lastPart;
            $newNumber = $lastNumber + 1;
            
            // Validasi overflow (max 999 pemeriksaan per hari)
            if ($newNumber > 999) {
                throw new \Exception('Batas maksimal pemeriksaan per hari tercapai (999 pemeriksaan)');
            }
        } else {
            // Hari ini belum ada pemeriksaan, mulai dari 1
            $newNumber = 1;
        }

        // Format dengan padding 3 digit: MB-06022026-001
        $newId = $prefix . str_pad($newNumber, 3, '0', STR_PAD_LEFT);

        // Validasi length total (harus 15 karakter)
        if (strlen($newId) !== 15) {
            throw new \Exception('Panjang ID tidak valid: ' . $newId . ' (expected 15, got ' . strlen($newId) . ')');
        }

        // Double-check: pastikan ID belum ada (untuk jaga-jaga)
        $maxAttempts = 50;
        $attempt = 0;
        
        while (\App\Models\Pemeriksaan::where('id_pemeriksaan', $newId)->exists() && $attempt < $maxAttempts) {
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

        // Log untuk debugging (optional)
        Log::info('Generated ID Pemeriksaan', [
            'id' => $newId,
            'date' => $dateFormat,
            'sequence' => $newNumber,
            'attempts' => $attempt
        ]);

        return $newId;
    }

    // Menampilkan detail pemeriksaan
    public function show(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->load('pasien', 'obatPemeriksaan.obat');
        
        // Load visit data jika ada
        $visit = Visit::where('patient_id', $pemeriksaan->id_pasien)
                     ->whereDate('waktu_datang', $pemeriksaan->tanggal_periksa)
                     ->with(['pregnancyRecord', 'childRecord', 'immunizationRecord', 'generalRecord', 'kbRecord'])
                     ->first();
        
        // Get specific record based on jenis kunjungan
        $visitRecord = null;
        if ($visit) {
            $visitRecord = match($visit->jenis_kunjungan) {
                'hamil' => $visit->pregnancyRecord,
                'anak' => $visit->childRecord,
                'imunisasi' => $visit->immunizationRecord,
                'umum' => $visit->generalRecord,
                'kb' => $visit->kbRecord,
                default => null,
            };
        }
        
        return view('Receptionist.pemeriksaan.show', compact('pemeriksaan', 'visit', 'visitRecord'));
    }

    // Form pengisian hasil pemeriksaan
    public function edit(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->load('pasien');
        return view('Receptionist.pemeriksaan.edit', compact('pemeriksaan'));
    }

    // Proses update hasil pemeriksaan
    public function update(Request $request, Pemeriksaan $pemeriksaan)
    {
        $request->validate([
            'tindakan'    => 'required|string',
            'total_harga' => 'required|numeric|min:0',
            'obat'        => 'nullable|array',
            'obat.*.id_obat' => 'nullable|exists:obat,id',
            'obat.*.jumlah'  => 'nullable|integer|min:1',
        ]);

        // Update data pemeriksaan
        $pemeriksaan->update([
            'tindakan'    => $request->tindakan,
            'total_harga' => $request->total_harga,
            'status'      => 'completed',
        ]);

        // Hapus obat lama jika ada
        \App\Models\ObatPemeriksaan::where('tambah_data_id', $pemeriksaan->id_pemeriksaan)->delete();

        // Simpan obat yang baru dipilih (jika ada)
        if ($request->obat) {
            foreach ($request->obat as $obatData) {
                // Skip jika obat tidak dipilih
                if (empty($obatData['id_obat'])) {
                    continue;
                }
                
                \App\Models\ObatPemeriksaan::create([
                    'tambah_data_id' => $pemeriksaan->id_pemeriksaan,
                    'id_obat'        => $obatData['id_obat'],
                    'jumlah'         => $obatData['jumlah'] ?? 1,
                    'subtotal'       => 0,
                ]);
            }
        }

        return redirect()->route('administrasi.pemeriksaan.index')->with('success', 'Pemeriksaan berhasil diselesaikan!');
    }

    // Hapus data pemeriksaan
    public function destroy(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->delete();

        return redirect()->route('administrasi.pemeriksaan.index')
                         ->with('success', 'Pemeriksaan berhasil dihapus.');
    }

    // Print PDF pemeriksaan
    public function print($id)
    {
        $pemeriksaan = \App\Models\Pemeriksaan::with([
            'visit.pregnancyRecord',
            'visit.childRecord',
            'visit.immunizationRecord',
            'visit.generalRecord',
            'visit.kbRecord',
            'pasien'
        ])->where('id_pemeriksaan', $id)->firstOrFail();

        $visit = $pemeriksaan->visit;

        if (!$visit) {
            abort(404, 'Visit tidak ditemukan untuk pemeriksaan ini.');
        }

        $jenisKunjungan = $visit->jenis_kunjungan;

        // Ambil record spesifik berdasarkan jenis
        $visitRecord = match ($jenisKunjungan) {
            'hamil'      => $visit->pregnancyRecord,
            'anak'       => $visit->childRecord,
            'imunisasi'  => $visit->immunizationRecord,
            'umum'       => $visit->generalRecord,
            'kb'         => $visit->kbRecord,
            default      => null,
        };

        return view('Receptionist.pemeriksaan.print', [
            'pemeriksaan'   => $pemeriksaan,
            'visitRecord'   => $visitRecord,
            'jenisKunjungan'=> $jenisKunjungan,
        ]);
    }

    // Form untuk lengkapi data post-pemeriksaan fisik
    public function completeForm(Pemeriksaan $pemeriksaan)
    {
        // Load relasi pasien dan visit
        $pemeriksaan->load('pasien', 'visit.pregnancyRecord', 'visit.childRecord', 'visit.immunizationRecord', 'visit.generalRecord');
        
        // Get visit dari relasi
        $visit = $pemeriksaan->visit;
        
        // Fallback: Jika tidak ada visit dari relasi, cari berdasarkan tanggal (untuk data lama)
        if (!$visit) {
            $visit = Visit::where('patient_id', $pemeriksaan->id_pasien)
                         ->whereDate('waktu_datang', $pemeriksaan->tanggal_periksa)
                         ->with(['pregnancyRecord', 'childRecord', 'immunizationRecord', 'generalRecord'])
                         ->first();
        }
        
        return view('Receptionist.pemeriksaan.complete', compact('pemeriksaan', 'visit'));
    }

    // Proses update data post-pemeriksaan fisik
    public function updateComplete(Request $request, Pemeriksaan $pemeriksaan)
    {
        // Validasi input
        $validated = $request->validate([
            'diagnosa'       => 'required|string|max:500|min:3',
            'tindakan'       => 'nullable|string',
            'catatan_medis'  => 'nullable|string',
            'total_harga'    => 'required|numeric|min:0',
            'obat'           => 'nullable|array',
            'obat.*.id_obat' => 'nullable|exists:obat,id',
            'obat.*.jumlah'  => 'nullable|integer|min:1',
            
            // Untuk ibu hamil
            'tinggi_fundus'     => 'nullable|numeric|min:0',
            'tindakan_saran'    => 'nullable|string',
        ], [
            'diagnosa.required' => 'Diagnosa wajib diisi',
            'diagnosa.min' => 'Keluhan minimal 3 karakter',
            'total_harga.required' => 'Total biaya pemeriksaan wajib diisi',
            'total_harga.min' => 'Total biaya tidak boleh negatif',
        ]);

        try {
            return DB::transaction(function () use ($request, $pemeriksaan, $validated) {
                // Update data pemeriksaan utama
                $pemeriksaan->update([
                    'diagnosa'      => $request->diagnosa,
                    'tindakan'      => $request->tindakan,
                    'catatan_medis' => $request->catatan_medis,
                    'total_harga'   => $request->total_harga,
                    'status'        => 'completed',
                ]);

                // Update data spesifik berdasarkan jenis kunjungan.
                // Prioritaskan visit_id agar tidak salah update jika pasien punya >1 kunjungan di tanggal yang sama.
                $visit = null;
                if (!empty($pemeriksaan->visit_id)) {
                    $visit = Visit::with('pregnancyRecord')->find($pemeriksaan->visit_id);
                }

                // Fallback untuk data lama yang belum punya visit_id
                if (!$visit) {
                    $visit = Visit::with('pregnancyRecord')
                        ->where('patient_id', $pemeriksaan->id_pasien)
                        ->whereDate('waktu_datang', $pemeriksaan->tanggal_periksa)
                        ->orderByDesc('waktu_datang')
                        ->first();
                }

                if ($visit && $visit->jenis_kunjungan === 'hamil') {
                    // Update pregnancy record dengan tinggi fundus
                    $pregnancyRecord = $visit->pregnancyRecord;
                    if ($pregnancyRecord) {
                        $pregnancyRecord->update([
                            'tinggi_fundus'  => $request->tinggi_fundus,
                            'tindakan_saran' => $request->tindakan_saran,
                        ]);
                    } else {
                        PregnancyRecord::create([
                            'visit_id' => $visit->id,
                            'tinggi_fundus'  => $request->tinggi_fundus,
                            'tindakan_saran' => $request->tindakan_saran,
                        ]);
                    }
                }

                // Hapus obat lama jika ada
                \App\Models\ObatPemeriksaan::where('tambah_data_id', $pemeriksaan->id_pemeriksaan)->delete();

                // Simpan obat yang baru dipilih (jika ada)
                if ($request->obat) {
                    foreach ($request->obat as $obatData) {
                        // Skip jika obat tidak dipilih
                        if (empty($obatData['id_obat'])) {
                            continue;
                        }
                        
                        \App\Models\ObatPemeriksaan::create([
                            'tambah_data_id' => $pemeriksaan->id_pemeriksaan,
                            'id_obat'        => $obatData['id_obat'],
                            'jumlah'         => $obatData['jumlah'] ?? 1,
                            'subtotal'       => 0,
                        ]);
                    }
                }

                return redirect()->route('administrasi.pemeriksaan.index')
                                 ->with('success', 'Data pemeriksaan berhasil dilengkapi!');
            });
        } catch (\Exception $e) {
            Log::error('Error completing pemeriksaan: ' . $e->getMessage());
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }
}