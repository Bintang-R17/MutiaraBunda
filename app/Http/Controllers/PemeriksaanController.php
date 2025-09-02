<?php

namespace App\Http\Controllers;

use App\Models\Pemeriksaan;
use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
    // Menampilkan semua data pemeriksaan
    public function index()
    {
        $data = Pemeriksaan::all();
        return view('pemeriksaan.index', compact('data'));
    }

    // Form pendaftaran pemeriksaan
    public function create()
    {
        return view('pemeriksaan.create');
    }

    // Proses simpan pendaftaran pemeriksaan
    public function store(Request $request)
    {
        $request->validate([
            'id_pasien'      => 'required|integer',
            'tanggal_periksa'=> 'required|date',
            'umur'           => 'required|integer',
            'tensi'          => 'nullable|string',
            'tinggi_badan'   => 'nullable|numeric',
            'berat_badan'    => 'nullable|numeric',
        ]);

        Pemeriksaan::create([
            'id_pasien'      => $request->id_pasien,
            'tanggal_periksa'=> $request->tanggal_periksa,
            'umur'           => $request->umur,
            'tensi'          => $request->tensi,
            'tinggi_badan'   => $request->tinggi_badan,
            'berat_badan'    => $request->berat_badan,
            'status'         => 'pending',
        ]);

        return redirect()->route('pemeriksaan.index')->with('success', 'Pendaftaran pemeriksaan berhasil!');
    }

    // Menampilkan detail pemeriksaan
    public function show(Pemeriksaan $pemeriksaan)
    {
        return view('pemeriksaan.show', compact('pemeriksaan'));
    }

    // Form pengisian hasil pemeriksaan
    public function edit(Pemeriksaan $pemeriksaan)
    {
        return view('pemeriksaan.edit', compact('pemeriksaan'));
    }

    // Proses update hasil pemeriksaan
    public function update(Request $request, Pemeriksaan $pemeriksaan)
    {
        $request->validate([
            'nama_pemeriksa' => 'required|string|max:100',
            'diagnosa'       => 'required|string',
            'tindakan'       => 'required|string',
            'total_harga'    => 'required|numeric',
        ]);

        $pemeriksaan->update([
            'nama_pemeriksa' => $request->nama_pemeriksa,
            'diagnosa'       => $request->diagnosa,
            'tindakan'       => $request->tindakan,
            'total_harga'    => $request->total_harga,
            'status'         => 'completed',
        ]);

        return redirect()->route('pemeriksaan.index')->with('success', 'Hasil pemeriksaan berhasil disimpan!');
    }

    // Hapus data pemeriksaan
    public function destroy(Pemeriksaan $pemeriksaan)
    {
        $pemeriksaan->delete();

        return redirect()->route('pemeriksaan.index')
                         ->with('success', 'Pemeriksaan berhasil dihapus.');
    }
}
