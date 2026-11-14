<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;

use App\Models\ImmunizationVaccine;
use App\Models\Pemeriksaan;
use App\Models\Visit;
use App\Services\Pemeriksaan\PemeriksaanWorkflowService;
use App\Http\Requests\Administrasi\Pemeriksaan\StorePemeriksaanRequest;
use App\Http\Requests\Administrasi\Pemeriksaan\UpdatePemeriksaanRequest;
use App\Http\Requests\Administrasi\Pemeriksaan\CompletePemeriksaanRequest;
use Barryvdh\Snappy\PdfWrapper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\QueryException;
use App\Models\PregnancyRecord;

class PemeriksaanController extends Controller
{
    public function __construct(
        private readonly PemeriksaanWorkflowService $workflowService,
        private readonly PdfWrapper $pdf
    ) {
    }

    // Menampilkan semua data pemeriksaan
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = strtolower((string) $request->query('status', ''));
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        // Normalisasi nilai status agar tetap kompatibel dengan istilah "complete".
        if ($status === 'complete') {
            $status = 'completed';
        }

        $query = Pemeriksaan::query()->with('pasien');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('id_pemeriksaan', 'like', '%' . $search . '%')
                    ->orWhere('nama_pemeriksa', 'like', '%' . $search . '%')
                    ->orWhereHas('pasien', function ($pasienQuery) use ($search) {
                        $pasienQuery->where('nama', 'like', '%' . $search . '%');
                    });
            });
        }

        if (in_array($status, ['pending', 'completed'], true)) {
            $query->where('status', $status);
        }

        if (!empty($dateFrom)) {
            $query->whereDate('tanggal_periksa', '>=', $dateFrom);
        }

        if (!empty($dateTo)) {
            $query->whereDate('tanggal_periksa', '<=', $dateTo);
        }

        $data = $query->orderBy('tanggal_periksa', 'desc')
            ->paginate(10)
            ->appends($request->query());

        return view('Receptionist.pemeriksaan.index', compact('data'));
    }

    // Form pendaftaran pemeriksaan
    public function create()
    {
        return view('Receptionist.pemeriksaan.create');
    }

    // Proses simpan pendaftaran pemeriksaan
    public function store(StorePemeriksaanRequest $request)
    {
        $validated = $request->validated();

        try {
            $pemeriksaan = $this->workflowService->register($validated, (int) auth()->id());

            return redirect()->route('administrasi.pemeriksaan.print', $pemeriksaan->id_pemeriksaan)
                ->with('success', 'Pendaftaran pemeriksaan berhasil! ID: ' . $pemeriksaan->id_pemeriksaan);
        } catch (QueryException $e) {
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

    // Menampilkan detail pemeriksaan
    public function show(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->load('pasien', 'obatPemeriksaan.obat');
        
        $visit = $pemeriksaan->visit;
        if ($visit) {
            $visit->load(['pregnancyRecord', 'childRecord', 'immunizationRecords', 'generalRecord', 'kbRecord']);
        } else {
            $visit = Visit::where('patient_id', $pemeriksaan->id_pasien)
                         ->whereDate('waktu_datang', $pemeriksaan->tanggal_periksa)
                         ->with(['pregnancyRecord', 'childRecord', 'immunizationRecords', 'generalRecord', 'kbRecord'])
                         ->first();
        }

        $immunizationRecords = $visit?->immunizationRecords ?? collect();
        
        // Get specific record based on jenis kunjungan
        $visitRecord = null;
        if ($visit) {
            $visitRecord = match($visit->jenis_kunjungan) {
                'hamil' => $visit->pregnancyRecord,
                'anak' => $visit->childRecord,
                'imunisasi' => $immunizationRecords->first(),
                'umum' => $visit->generalRecord,
                'kb' => $visit->kbRecord,
                default => null,
            };
        }
        
        return view('Receptionist.pemeriksaan.show', compact('pemeriksaan', 'visit', 'visitRecord', 'immunizationRecords'));
    }

    // Form pengisian hasil pemeriksaan
    public function edit(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->load(['pasien', 'visit.immunizationRecords']);

        $vaccineOptions = ImmunizationVaccine::jenisVaksinList();

        return view('Receptionist.pemeriksaan.edit', compact('pemeriksaan', 'vaccineOptions'));
    }

    // Proses update hasil pemeriksaan
    public function update(UpdatePemeriksaanRequest $request, Pemeriksaan $pemeriksaan)
    {
        $validated = $request->validated();

        $this->workflowService->finalize($pemeriksaan, $validated);

        return redirect()->route('administrasi.pemeriksaan.index')->with('success', 'Pemeriksaan berhasil diselesaikan!');
    }

    // Hapus data pemeriksaan
    public function destroy(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->delete();

        return redirect()->route('administrasi.pemeriksaan.index')
                         ->with('success', 'Pemeriksaan berhasil dihapus.');
    }

    // Preview struk pemeriksaan
    public function print($id)
    {
        return view('Receptionist.pemeriksaan.print', $this->loadPrintData($id));
    }

    // Cetak PDF struk pemeriksaan
    public function printPdf($id)
    {
        $data = $this->loadPrintData($id);

        try {
            return $this->pdf
                ->loadView('Receptionist.pemeriksaan.pdf', $data)
                ->setPaper('a4')
                ->inline('pemeriksaan-' . $id . '.pdf');
        } catch (\Throwable $e) {
            Log::error('Gagal membuat PDF pemeriksaan: ' . $e->getMessage(), [
                'id_pemeriksaan' => $id,
            ]);

            return redirect()
                ->route('administrasi.pemeriksaan.print', $id)
                ->with('error', 'Gagal membuat PDF. Silakan coba lagi.');
        }
    }

    private function loadPrintData(string $id): array
    {
        $pemeriksaan = Pemeriksaan::with([
            'visit.pregnancyRecord',
            'visit.childRecord',
            'visit.immunizationRecords',
            'visit.generalRecord',
            'visit.kbRecord',
            'obatPemeriksaan.obat',
            'pasien'
        ])->where('id_pemeriksaan', $id)->firstOrFail();

        $visit = $pemeriksaan->visit;

        if (!$visit) {
            abort(404, 'Visit tidak ditemukan untuk pemeriksaan ini.');
        }

        $jenisKunjungan = $visit->jenis_kunjungan;
        $immunizationRecords = $visit->immunizationRecords;

        $visitRecord = match ($jenisKunjungan) {
            'hamil' => $visit->pregnancyRecord,
            'anak' => $visit->childRecord,
            'imunisasi' => $immunizationRecords->first(),
            'umum' => $visit->generalRecord,
            'kb' => $visit->kbRecord,
            default => null,
        };

        return [
            'pemeriksaan' => $pemeriksaan,
            'visitRecord' => $visitRecord,
            'immunizationRecords' => $immunizationRecords,
            'jenisKunjungan' => $jenisKunjungan,
        ];
    }

    // Form untuk lengkapi data post-pemeriksaan fisik
    public function completeForm(Pemeriksaan $pemeriksaan)
    {
        // Load relasi pasien dan visit
        $pemeriksaan->load('pasien', 'visit.pregnancyRecord', 'visit.childRecord', 'visit.immunizationRecords', 'visit.generalRecord');
        
        // Get visit dari relasi
        $visit = $pemeriksaan->visit;
        
        // Fallback: Jika tidak ada visit dari relasi, cari berdasarkan tanggal (untuk data lama)
        if (!$visit) {
            $visit = Visit::where('patient_id', $pemeriksaan->id_pasien)
                         ->whereDate('waktu_datang', $pemeriksaan->tanggal_periksa)
                         ->with(['pregnancyRecord', 'childRecord', 'immunizationRecords', 'generalRecord'])
                         ->first();
        }

        $ancHistory = collect();
        if ($visit && $visit->jenis_kunjungan === 'hamil') {
            $ancHistory = PregnancyRecord::query()
                ->join('visits', 'visits.id', '=', 'pregnancy_records.visit_id')
                ->where('visits.patient_id', $pemeriksaan->id_pasien)
                ->where('visits.jenis_kunjungan', 'hamil')
                ->where('pregnancy_records.visit_id', '!=', $visit->id)
                ->select('pregnancy_records.*', 'visits.waktu_datang')
                ->orderByDesc('visits.waktu_datang')
                ->limit(10)
                ->get();
        }
        
        $vaccineOptions = ImmunizationVaccine::jenisVaksinList();

        return view('Receptionist.pemeriksaan.complete', compact('pemeriksaan', 'visit', 'ancHistory', 'vaccineOptions'));
    }

    // Proses update data post-pemeriksaan fisik
    public function updateComplete(CompletePemeriksaanRequest $request, Pemeriksaan $pemeriksaan)
    {
        $validated = $request->validated();

        try {
            $this->workflowService->complete($pemeriksaan, $validated);

            return redirect()->route('administrasi.pemeriksaan.index')
                ->with('success', 'Data pemeriksaan berhasil dilengkapi!');
        } catch (\Exception $e) {
            Log::error('Error completing pemeriksaan: ' . $e->getMessage());
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()]);
        }
    }

}