<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Visit;
use App\Models\PregnancyRecord;
use App\Models\ChildRecord;
use App\Models\ImmunizationRecord;
use App\Models\GeneralRecord;
use App\Models\Kbrecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VisitController extends Controller
{
    /**
     * Tampilkan daftar kunjungan
     */
    public function index(Request $request)
    {
        $query = Visit::with(['patient', 'bidan'])
                     ->orderBy('waktu_datang', 'desc');

        // Filter by jenis kunjungan
        if ($request->filled('jenis')) {
            $query->where('jenis_kunjungan', $request->jenis);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date
        if ($request->filled('tanggal')) {
            $query->whereDate('waktu_datang', $request->tanggal);
        }

        $visits = $query->paginate(20);

        return view('visits.index', compact('visits'));
    }

    /**
     * Step 1: Pilih pasien untuk kunjungan baru
     */
    public function selectPatient(Request $request)
    {
        $search = $request->input('search');
        
        $patients = Pasien::query()
            ->when($search, function($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%")
                  ->orWhere('no_telp', 'like', "%{$search}%");
            })
            ->orderBy('nama')
            ->paginate(15);

        return view('visits.select-patient', compact('patients', 'search'));
    }

    /**
     * Step 2: Pilih jenis kunjungan
     */
    public function selectType($patientId)
    {
        $patient = Pasien::findOrFail($patientId);
        
        return view('visits.select-type', compact('patient'));
    }

    /**
     * Step 3: Form kunjungan sesuai jenis
     */
    public function create(Request $request, $patientId)
    {
        $patient = Pasien::findOrFail($patientId);
        $jenis = $request->input('jenis');

        // Validasi jenis kunjungan
        $validJenis = ['hamil', 'anak', 'umum', 'imunisasi','kb'];
        if (!in_array($jenis, $validJenis)) {
            return redirect()->route('visits.select-type', $patientId)
                           ->with('error', 'Jenis kunjungan tidak valid');
        }

        // Load jadwal imunisasi jika jenis imunisasi
        $jadwalImunisasi = null;
        if ($jenis === 'imunisasi') {
            $jadwalImunisasi = ImmunizationRecord::jadwalImunisasi();
        }

        return view("visits.forms.{$jenis}", compact('patient', 'jadwalImunisasi'));
    }

    /**
     * Simpan kunjungan baru
     */
    public function store(Request $request, $patientId)
    {
        $patient = Pasien::findOrFail($patientId);
        $jenis = $request->input('jenis_kunjungan');

        // Validasi base
        $request->validate([
            'jenis_kunjungan' => 'required|in:hamil,anak,umum,imunisasi,kb',
            'waktu_datang' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            // Create visit
            $visit = Visit::create([
                'patient_id' => $patientId,
                'bidan_id' => auth()->id(),
                'jenis_kunjungan' => $jenis,
                'waktu_datang' => $request->waktu_datang,
                'waktu_selesai' => $request->waktu_selesai,
                'catatan_singkat' => $request->catatan_singkat,
                'status' => $request->status ?? 'waiting',
            ]);

            // Create specific record based on jenis
            $this->createSpecificRecord($visit, $jenis, $request);

            DB::commit();

            return redirect()->route('visits.show', $visit->id)
                           ->with('success', 'Kunjungan berhasil disimpan');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                       ->with('error', 'Gagal menyimpan kunjungan: ' . $e->getMessage());
        }
    }

    /**
     * Detail kunjungan
     */
    public function show($id)
    {
        $visit = Visit::with(['patient', 'bidan'])->findOrFail($id);
        
        // Load specific record based on jenis
        $record = match($visit->jenis_kunjungan) {
            'hamil' => $visit->pregnancyRecord,
            'anak' => $visit->childRecord,
            'imunisasi' => $visit->immunizationRecord,
            'umum' => $visit->generalRecord,
            'kb' => $visit->kbRecord,
            default => null,
        };

        return view('visits.show', compact('visit', 'record'));
    }

    /**
     * Edit kunjungan
     */
    public function edit($id)
    {
        $visit = Visit::with(['patient'])->findOrFail($id);
        
        // Load specific record
        $record = match($visit->jenis_kunjungan) {
            'hamil' => $visit->pregnancyRecord,
            'anak' => $visit->childRecord,
            'imunisasi' => $visit->immunizationRecord,
            'umum' => $visit->generalRecord,
            'kb' => $visit->kbRecord,
            default => null,
        };

        $jadwalImunisasi = null;
        if ($visit->jenis_kunjungan === 'imunisasi') {
            $jadwalImunisasi = ImmunizationRecord::jadwalImunisasi();
        }

        return view("visits.forms.{$visit->jenis_kunjungan}", compact('visit', 'record', 'jadwalImunisasi'));
    }

    /**
     * Update kunjungan
     */
    public function update(Request $request, $id)
    {
        $visit = Visit::findOrFail($id);

        $request->validate([
            'waktu_datang' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            // Update visit
            $visit->update([
                'waktu_datang' => $request->waktu_datang,
                'waktu_selesai' => $request->waktu_selesai,
                'catatan_singkat' => $request->catatan_singkat,
                'status' => $request->status ?? $visit->status,
            ]);

            // Update specific record
            $this->updateSpecificRecord($visit, $request);

            DB::commit();

            return redirect()->route('visits.show', $visit->id)
                           ->with('success', 'Kunjungan berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                       ->with('error', 'Gagal memperbarui kunjungan: ' . $e->getMessage());
        }
    }

    /**
     * Hapus kunjungan
     */
    public function destroy($id)
    {
        $visit = Visit::findOrFail($id);
        $patientId = $visit->patient_id;

        $visit->delete(); // cascade akan hapus record terkait

        return redirect()->route('patients.show', $patientId)
                       ->with('success', 'Kunjungan berhasil dihapus');
    }

    /**
     * Helper: Create specific record based on jenis kunjungan
     */
    private function createSpecificRecord(Visit $visit, string $jenis, Request $request)
    {
        switch ($jenis) {
            case 'hamil':
                $request->validate([
                    'usia_kehamilan' => 'required|integer|min:1|max:42',
                    'tekanan_darah' => 'required|string',
                    'berat_badan' => 'required|numeric|min:0',
                    'tindakan_saran' => 'required|string',
                ]);

                PregnancyRecord::create([
                    'visit_id' => $visit->id,
                    'usia_kehamilan' => $request->usia_kehamilan,
                    'tekanan_darah' => $request->tekanan_darah,
                    'berat_badan' => $request->berat_badan,
                    'tinggi_fundus' => $request->tinggi_fundus,
                    'keluhan_utama' => $request->keluhan_utama,
                    'tindakan_saran' => $request->tindakan_saran,
                ]);
                break;

            case 'anak':
                $request->validate([
                    'berat_badan' => 'required|numeric|min:0',
                    'tinggi_badan' => 'required|numeric|min:0',
                ]);

                ChildRecord::create([
                    'visit_id' => $visit->id,
                    'berat_badan' => $request->berat_badan,
                    'tinggi_badan' => $request->tinggi_badan,
                    'suhu_tubuh' => $request->suhu_tubuh,
                ]);
                break;

            case 'imunisasi':
                $request->validate([
                    'jenis_imunisasi' => 'required|string',
                    'dosis_ke' => 'required|integer|min:1',
                ]);

                ImmunizationRecord::create([
                    'visit_id' => $visit->id,
                    'jenis_imunisasi' => $request->jenis_imunisasi,
                    'dosis_ke' => $request->dosis_ke,
                    'lokasi_suntik' => $request->lokasi_suntik,
                    'catatan_reaksi' => $request->catatan_reaksi,
                ]);
                break;

            case 'umum':
                $request->validate([
                    'keluhan' => 'required|string',
                    'tindakan' => 'required|string',
                ]);

                GeneralRecord::create([
                    'visit_id' => $visit->id,
                    'keluhan' => $request->keluhan,
                    'pemeriksaan_singkat' => $request->pemeriksaan_singkat,
                    'tindakan' => $request->tindakan,
                    'saran' => $request->saran,
                ]);
                break;
            case 'kb':
                $request->validate([
                    'metode_kb' => 'required|string',
                    'jumlah_anak_laki' => 'required|integer|min:0',
                    'jumlah_anak_perempuan' => 'required|integer|min:0',
                ]);

                Kbrecord::create([
                    'visit_id' => $visit->id,
                    'metode_kb' => $request->metode_kb,
                    'jenis_detail' => $request->jenis_detail,
                    'jumlah_anak_laki' => $request->jumlah_anak_laki,
                    'jumlah_anak_perempuan' => $request->jumlah_anak_perempuan,
                    'catatan' => $request->catatan,
                ]);
            break;
        }
    }

    /**
     * Helper: Update specific record
     */
    private function updateSpecificRecord(Visit $visit, Request $request)
    {
        switch ($visit->jenis_kunjungan) {
            case 'hamil':
                $request->validate([
                    'usia_kehamilan' => 'required|integer|min:1|max:42',
                    'tekanan_darah' => 'required|string',
                    'berat_badan' => 'required|numeric|min:0',
                    'tindakan_saran' => 'required|string',
                ]);

                $visit->pregnancyRecord->update([
                    'usia_kehamilan' => $request->usia_kehamilan,
                    'tekanan_darah' => $request->tekanan_darah,
                    'berat_badan' => $request->berat_badan,
                    'tinggi_fundus' => $request->tinggi_fundus,
                    'keluhan_utama' => $request->keluhan_utama,
                    'tindakan_saran' => $request->tindakan_saran,
                ]);
                break;

            case 'anak':
                $request->validate([
                    'berat_badan' => 'required|numeric|min:0',
                    'tinggi_badan' => 'required|numeric|min:0',
                ]);

                $visit->childRecord->update([
                    'berat_badan' => $request->berat_badan,
                    'tinggi_badan' => $request->tinggi_badan,
                    'suhu_tubuh' => $request->suhu_tubuh,
                    'keluhan' => $request->keluhan,
                ]);
                break;

            case 'imunisasi':
                $request->validate([
                    'jenis_imunisasi' => 'required|string',
                    'dosis_ke' => 'required|integer|min:1',
                ]);

                $visit->immunizationRecord->update([
                    'jenis_imunisasi' => $request->jenis_imunisasi,
                    'dosis_ke' => $request->dosis_ke,
                    'lokasi_suntik' => $request->lokasi_suntik,
                    'catatan_reaksi' => $request->catatan_reaksi,
                ]);
                break;

            case 'umum':
                $request->validate([
                    'keluhan' => 'required|string',
                    'tindakan' => 'required|string',
                ]);

                $visit->generalRecord->update([
                    'keluhan' => $request->keluhan,
                    'pemeriksaan_singkat' => $request->pemeriksaan_singkat,
                    'tindakan' => $request->tindakan,
                    'saran' => $request->saran,
                ]);
                break;
            case 'kb':
                $request->validate([
                    'metode_kb' => 'required|string',
                    'jumlah_anak_laki' => 'required|integer|min:0',
                    'jumlah_anak_perempuan' => 'required|integer|min:0',
                ]);

                $visit->kbRecord->update([
                    'metode_kb' => $request->metode_kb,
                    'jenis_detail' => $request->jenis_detail,
                    'jumlah_anak_laki' => $request->jumlah_anak_laki,
                    'jumlah_anak_perempuan' => $request->jumlah_anak_perempuan,
                    'catatan' => $request->catatan,
                ]);
            break;  
        }
    }
}
