<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Barryvdh\Snappy\Facades\SnappyPdf;

class PasienController extends Controller
{
    // Tampilkan semua data
    public function index(Request $request)
    {
        $query = Pasien::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search', ''));
            $normalizedNik = Pasien::normalizeNik($search);

            $query->where(function ($q) use ($search, $normalizedNik) {
                $q->where('nama', 'like', '%' . $search . '%')
                    ->orWhere('nama_kk', 'like', '%' . $search . '%')
                    ->orWhere('alamat', 'like', '%' . $search . '%')
                    ->orWhere('dukuh', 'like', '%' . $search . '%')
                    ->orWhere('desa', 'like', '%' . $search . '%')
                    ->orWhere('kecamatan', 'like', '%' . $search . '%')
                    ->orWhere('kabupaten', 'like', '%' . $search . '%')
                    ->orWhere('no_telp', 'like', '%' . $search . '%');

                if (is_numeric($search)) {
                    $q->orWhere('id', (int) $search);
                }

                if ($normalizedNik !== '') {
                    if (strlen($normalizedNik) === 16) {
                        $q->orWhere('nik_hash', Pasien::makeNikHash($normalizedNik));
                    } elseif (strlen($normalizedNik) === 4) {
                        $q->orWhere('nik_last4', $normalizedNik);
                    }
                }
            });
        }

        $jenisKelamin = $request->input('jenis_kelamin');
        if ($request->filled('jenis_kelamin') && in_array($jenisKelamin, ['L', 'P'], true)) {
            $query->where('jenis_kelamin', $jenisKelamin);
        }

        if ($request->filled('rentang_umur')) {
            $rentangUmur = (string) $request->input('rentang_umur');
            switch ($rentangUmur) {
                case 'balita':
                    $query->whereDate('tanggal_lahir', '>=', now()->subYears(5)->toDateString());
                    break;
                case 'anak':
                    $query->whereDate('tanggal_lahir', '>=', now()->subYears(18)->toDateString())
                        ->whereDate('tanggal_lahir', '<', now()->subYears(5)->toDateString());
                    break;
                case 'dewasa':
                    $query->whereDate('tanggal_lahir', '>=', now()->subYears(60)->toDateString())
                        ->whereDate('tanggal_lahir', '<', now()->subYears(18)->toDateString());
                    break;
                case 'lansia':
                    $query->whereDate('tanggal_lahir', '<', now()->subYears(60)->toDateString());
                    break;
            }
        }

        if ($request->filled('desa')) {
            $desa = trim((string) $request->input('desa'));
            $query->where('desa', 'like', '%' . $desa . '%');
        }

        if ($request->filled('kecamatan')) {
            $kecamatan = trim((string) $request->input('kecamatan'));
            $query->where('kecamatan', 'like', '%' . $kecamatan . '%');
        }

        if ($request->filled('tanggal_daftar_mulai')) {
            $tanggalDaftarMulai = (string) $request->input('tanggal_daftar_mulai');
            $query->whereDate('created_at', '>=', $tanggalDaftarMulai);
        }

        if ($request->filled('tanggal_daftar_selesai')) {
            $tanggalDaftarSelesai = (string) $request->input('tanggal_daftar_selesai');
            $query->whereDate('created_at', '<=', $tanggalDaftarSelesai);
        }

        $sort = $request->input('sort', 'terbaru');
        switch ($sort) {
            case 'nama_asc':
                $query->orderBy('nama', 'asc');
                break;
            case 'nama_desc':
                $query->orderBy('nama', 'desc');
                break;
            case 'terlama':
                $query->orderBy('id', 'asc');
                break;
            case 'terbaru':
            default:
                $query->orderBy('id', 'desc');
                break;
        }

        $filteredQuery = clone $query;
        $filteredTotal = (clone $filteredQuery)->count();
        $filteredLaki = (clone $filteredQuery)->where('jenis_kelamin', 'L')->count();
        $filteredPerempuan = (clone $filteredQuery)->where('jenis_kelamin', 'P')->count();

        $pasienBaruBulanIni = Pasien::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        $usiaBalita = (clone $filteredQuery)
            ->whereDate('tanggal_lahir', '>=', now()->subYears(5)->toDateString())
            ->count();
        $usiaAnak = (clone $filteredQuery)
            ->whereDate('tanggal_lahir', '>=', now()->subYears(18)->toDateString())
            ->whereDate('tanggal_lahir', '<', now()->subYears(5)->toDateString())
            ->count();
        $usiaDewasa = (clone $filteredQuery)
            ->whereDate('tanggal_lahir', '>=', now()->subYears(60)->toDateString())
            ->whereDate('tanggal_lahir', '<', now()->subYears(18)->toDateString())
            ->count();
        $usiaLansia = (clone $filteredQuery)
            ->whereDate('tanggal_lahir', '<', now()->subYears(60)->toDateString())
            ->count();

        $pasien = $query->paginate(10)->appends($request->query());

        return view('Receptionist.pasien.index', compact(
            'pasien',
            'filteredTotal',
            'filteredLaki',
            'filteredPerempuan',
            'pasienBaruBulanIni',
            'usiaBalita',
            'usiaAnak',
            'usiaDewasa',
            'usiaLansia'
        ));
    }

    // Form tambah
    public function create()
    {
        return view('Receptionist.pasien.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nama_kk' => 'nullable|string|max:100',
            'nama_ibu' => 'nullable|string|max:100',
            'nama_ayah' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'dukuh' => 'nullable|string|max:100',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',
            'desa' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kabupaten' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'nik' => 'nullable|digits:16',
        ]);

        $normalizedNik = Pasien::normalizeNik($validated['nik'] ?? '');
        if ($normalizedNik !== '') {
            $nikHash = Pasien::makeNikHash($normalizedNik);
            $duplicate = Pasien::where('nik_hash', $nikHash)->exists();
            if ($duplicate) {
                return back()
                    ->withInput()
                    ->withErrors(['nik' => 'NIK sudah terdaftar.']);
            }

            $validated['nik'] = $normalizedNik;
        }

        Pasien::create($validated);

        return redirect()->route('administrasi.pasien.index')->with('success', 'Pasien berhasil ditambahkan');
    }

    // Tampilkan detail
    public function show(Pasien $pasien)
    {
        // Load relasi pemeriksaan (history medical record)
        $pasien->load('pemeriksaan');
        $riwayat = $pasien->pemeriksaan()
            ->with('visit')
            ->orderBy('tanggal_periksa', 'desc')
            ->get();
        return view('Receptionist.pasien.show', compact('pasien', 'riwayat'));
    }

    // Riwayat pemeriksaan lengkap per pasien
    public function riwayat(Pasien $pasien)
    {
        $riwayat = $pasien->pemeriksaan()
            ->with([
                'pasien',
                'visit.pregnancyRecord',
                'visit.childRecord',
                'visit.immunizationRecord',
                'visit.generalRecord',
                'visit.kbRecord',
                'visit.bidan',
                'obatPemeriksaan.obat',
            ])
            ->orderByDesc('tanggal_periksa')
            ->paginate(10);

        $ringkasan = [
            'total' => $pasien->pemeriksaan()->count(),
            'selesai' => $pasien->pemeriksaan()->where('status', 'completed')->count(),
            'pending' => $pasien->pemeriksaan()->where('status', 'pending')->count(),
            'total_biaya' => (float) $pasien->pemeriksaan()->sum('total_harga'),
        ];

        return view('Receptionist.pasien.riwayat', compact('pasien', 'riwayat', 'ringkasan'));
    }

    // Form edit
    public function edit(Pasien $pasien)
    {
        return view('Receptionist.pasien.edit', compact('pasien'));
    }

    // Update data
    public function update(Request $request, Pasien $pasien)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nama_kk' => 'nullable|string|max:100',
            'nama_ibu' => 'nullable|string|max:100',
            'nama_ayah' => 'nullable|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'dukuh' => 'nullable|string|max:100',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',
            'desa' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kabupaten' => 'nullable|string|max:100',
            'no_telp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'nik' => 'nullable|digits:16',
        ]);

        $normalizedNik = Pasien::normalizeNik($validated['nik'] ?? '');
        if ($normalizedNik !== '') {
            $nikHash = Pasien::makeNikHash($normalizedNik);
            $duplicate = Pasien::where('nik_hash', $nikHash)
                ->where('id', '!=', $pasien->id)
                ->exists();
            if ($duplicate) {
                return back()
                    ->withInput()
                    ->withErrors(['nik' => 'NIK sudah terdaftar.']);
            }

            $validated['nik'] = $normalizedNik;
        }

        $pasien->update($validated);

        return redirect()->route('administrasi.pasien.index')->with('success', 'Pasien berhasil diperbarui');
    }

    // Hapus data
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return redirect()->route('administrasi.pasien.index')->with('success', 'Pasien berhasil dihapus');
    }

    // Generate PDF history pasien
    public function printHistory(Request $request, Pasien $pasien)
    {
        $ids = $request->input('print_ids', []);
        
        // Validasi jika tidak ada yang dipilih
        if (empty($ids)) {
            return redirect()->back()->with('error', 'Silakan pilih minimal 1 riwayat pemeriksaan untuk di-print');
        }
        
        // Load data pemeriksaan dengan relasi obat
        $history = $pasien->pemeriksaan()
            ->with('obatPemeriksaan.obat')
            ->whereIn('id_pemeriksaan', $ids)
            ->orderBy('tanggal_periksa', 'desc')
            ->get();
            
        // Cek jika data tidak ditemukan
        if ($history->isEmpty()) {
            return redirect()->back()->with('error', 'Data pemeriksaan tidak ditemukan');
        }
        
        $pdf = SnappyPdf::loadView('Receptionist.pasien.pdf_history', compact('pasien', 'history'))
            ->setPaper('a6')
            ->setOption('margin-top', '0')
            ->setOption('margin-bottom', '0')
            ->setOption('margin-left', '0')
            ->setOption('margin-right', '0');
            
        return $pdf->inline('history_pasien_'.$pasien->id.'.pdf');
    }

    // AJAX search untuk autocomplete Select2
    public function searchAjax(Request $request)
    {
        $term = (string) $request->input('term', '');
        $jenisKelamin = $request->input('jenis_kelamin');

        $pasien = Pasien::query()
            ->when($request->filled('jenis_kelamin') && in_array($jenisKelamin, ['L', 'P'], true), function ($q) use ($jenisKelamin) {
                $q->where('jenis_kelamin', $jenisKelamin);
            })
            ->where(function ($q) use ($term) {
                $q->where('nama', 'LIKE', '%' . $term . '%')
                    ->orWhere('alamat', 'LIKE', '%' . $term . '%')
                    ->orWhere('no_telp', 'LIKE', '%' . $term . '%');

                if (is_numeric($term)) {
                    $q->orWhere('id', (int) $term);
                }
            })
            ->limit(10)
            ->get(['id', 'nama', 'alamat', 'no_telp', 'tanggal_lahir', 'jenis_kelamin'])
            ->map(function (Pasien $pasien) {
                return [
                    'id' => $pasien->id,
                    'nama' => $pasien->nama,
                    'alamat' => $pasien->alamat,
                    'no_telp' => $pasien->no_telp,
                    'tanggal_lahir' => $pasien->tanggal_lahir?->format('Y-m-d'),
                    'jenis_kelamin' => $pasien->jenis_kelamin,
                ];
            });

        return response()->json($pasien);
    }

}
