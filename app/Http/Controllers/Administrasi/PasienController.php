<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Barryvdh\Snappy\Facades\SnappyPdf;

class PasienController extends Controller
{
    // Tampilkan semua data
    public function index(request $request)
    {
        $query = pasien::query();

    if ($request->has('search')) {
        $query->where('nama', 'like', '%' . $request->search . '%');
    }

    // Urutkan dari yang terbaru (ID terbesar di atas)
    $pasien = $query->orderBy('id', 'desc')->paginate(10);

    return view('Receptionist.pasien.index', compact('pasien'));
    }

    // Form tambah
    public function create()
    {
        return view('Receptionist.pasien.create');
    }

    // Simpan data
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
        ]);

        Pasien::create($request->all());

        return redirect()->route('administrasi.pasien.index')->with('success', 'Pasien berhasil ditambahkan');
    }

    // Tampilkan detail
    public function show(Pasien $pasien)
    {
        // Load relasi pemeriksaan (history medical record)
        $pasien->load('pemeriksaan');
        $riwayat = $pasien->pemeriksaan()->orderBy('tanggal_periksa', 'desc')->get();
        return view('Receptionist.pasien.show', compact('pasien', 'riwayat'));
    }

    // Form edit
    public function edit(Pasien $pasien)
    {
        return view('Receptionist.pasien.edit', compact('pasien'));
    }

    // Update data
    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
        ]);

        $pasien->update($request->all());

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
            ->setPaper('a6');
            
        return $pdf->inline('history_pasien_'.$pasien->id.'.pdf');
    }

    // AJAX search untuk autocomplete Select2
    public function searchAjax(Request $request)
    {
        $term = $request->input('term', '', );
        
        $pasien = Pasien::where('nama', 'LIKE', '%' . $term . '%')
                        ->orWhere('alamat', 'LIKE', '%' . $term . '%')
                        ->orWhere('no_telp', 'LIKE', '%' . $term . '%')
                        ->limit(10)
                        ->get(['id', 'nama', 'alamat', 'no_telp', 'tanggal_lahir']);
        
        return response()->json($pasien);
    }

}
