<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Baby;

class BabyController extends Controller
{
    /**
     * Display a listing of babies
     */
    public function index(Request $request)
    {
        $query = Baby::query();
        $search = $request->input('search');

        // Search
        if ($search !== null && $search !== '') {
            $query->search($search);
        }

        $babies = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('Receptionist.bayi.index', compact('babies'));
    }

    /**
     * Show the form for creating a new baby
     */
    public function create()
    {
        return view('Receptionist.bayi.create');
    }

    /**
     * Store a newly created baby
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bayi' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_ibu' => 'required|string|max:255',
            'nama_ayah' => 'nullable|string|max:255',
            'alamat' => 'required|string',
            'nik' => 'nullable|digits:16',
            'dukuh' => 'nullable|string|max:25',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',
            'no_telp' => 'required|string|max:20',
            'berat_lahir' => 'nullable|numeric|min:0|max:10',
            'tinggi_lahir' => 'nullable|numeric|min:0|max:100',
            'golongan_darah' => 'nullable|string|max:5',
            'catatan' => 'nullable|string',
        ], [
            'nama_bayi.required' => 'Nama bayi harus diisi',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih',
            'nama_ibu.required' => 'Nama ibu harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'no_telp.required' => 'Nomor telepon harus diisi',
        ]);

        $normalizedNik = Baby::normalizeNik($validated['nik'] ?? '');
        if ($normalizedNik !== '') {
            $nikHash = Baby::makeNikHash($normalizedNik);
            $duplicate = Baby::where('nik_hash', $nikHash)->exists();
            if ($duplicate) {
                return back()
                    ->withInput()
                    ->with('error', 'NIK bayi sudah terdaftar.');
            }

            $validated['nik'] = $normalizedNik;
        }

        try {
            Baby::create($validated);

            return redirect()
                ->route('administrasi.bayi.index')
                ->with('success', 'Data bayi berhasil ditambahkan!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified baby
     */
    public function show(string $id)
    {
        $baby = Baby::with('immunizationRegistrations.vaccines')->findOrFail($id);

        return view('Receptionist.bayi.show', compact('baby'));
    }

    /**
     * Show the form for editing the specified baby
     */
    public function edit(string $id)
    {
        $baby = Baby::findOrFail($id);

        return view('Receptionist.bayi.edit', compact('baby'));
    }

    /**
     * Update the specified baby
     */
    public function update(Request $request, string $id)
    {
        $baby = Baby::findOrFail($id);

        $validated = $request->validate([
            'nama_bayi' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'nama_ibu' => 'required|string|max:255',
            'nama_ayah' => 'nullable|string|max:255',
            'alamat' => 'required|string',
            'nik' => 'nullable|digits:16',
            'no_telp' => 'required|string|max:20',
            'berat_lahir' => 'nullable|numeric|min:0|max:10',
            'tinggi_lahir' => 'nullable|numeric|min:0|max:100',
            'golongan_darah' => 'nullable|string|max:5',
            'catatan' => 'nullable|string',
        ], [
            'nama_bayi.required' => 'Nama bayi harus diisi',
            'tanggal_lahir.required' => 'Tanggal lahir harus diisi',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
            'jenis_kelamin.required' => 'Jenis kelamin harus dipilih',
            'nama_ibu.required' => 'Nama ibu harus diisi',
            'alamat.required' => 'Alamat harus diisi',
            'no_telp.required' => 'Nomor telepon harus diisi',
        ]);

        $normalizedNik = Baby::normalizeNik($validated['nik'] ?? '');
        if ($normalizedNik !== '') {
            $nikHash = Baby::makeNikHash($normalizedNik);
            $duplicate = Baby::where('nik_hash', $nikHash)
                ->where('id', '!=', $baby->id)
                ->exists();
            if ($duplicate) {
                return back()
                    ->withInput()
                    ->with('error', 'NIK bayi sudah terdaftar.');
            }

            $validated['nik'] = $normalizedNik;
        }

        try {
            $baby->update($validated);

            return redirect()
                ->route('administrasi.bayi.show', $baby->id)
                ->with('success', 'Data bayi berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified baby
     */
    public function destroy(string $id)
    {
        $baby = Baby::findOrFail($id);

        // Check if baby has immunization records
        if ($baby->immunizationRegistrations()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus bayi yang sudah memiliki riwayat imunisasi');
        }

        $baby->delete();

        return redirect()
            ->route('administrasi.bayi.index')
            ->with('success', 'Data bayi berhasil dihapus');
    }

    /**
     * AJAX: Search babies for select2
     */
    public function searchAjax(Request $request)
    {
        $term = $request->input('term', '');

        $babies = Baby::where('nama_bayi', 'like', "%{$term}%")
            ->orWhere('nama_ibu', 'like', "%{$term}%")
            ->limit(10)
            ->get(['id', 'nama_bayi', 'tanggal_lahir', 'nama_ibu']);

        return response()->json($babies->map(function ($baby) {
            return [
                'id' => $baby->id,
                'nama' => $baby->nama_bayi,
                'usia' => $baby->usia_lengkap,
                'nama_ibu' => $baby->nama_ibu,
            ];
        }));
    }
}
