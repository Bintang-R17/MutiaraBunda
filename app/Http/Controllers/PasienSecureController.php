<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;

/**
 * CONTOH IMPLEMENTASI: Controller dengan NIK Security Features
 * 
 * File ini adalah contoh bagaimana menggunakan fitur keamanan NIK
 * yang sudah diimplementasikan di Model Pasien.
 */
class PasienSecureController extends Controller
{
    /**
     * CONTOH 1: Menampilkan list pasien dengan NIK ter-mask
     * Cocok untuk halaman index/listing
     */
    public function index()
    {
        $pasien = Pasien::all();
        
        return view('pasien.index', [
            'pasien' => $pasien->map(function($p) {
                return [
                    'id' => $p->id,
                    'nama' => $p->nama,
                    'nik' => $p->nik_masked, // NIK ter-mask: 3201***********34
                    'alamat' => $p->alamat,
                    'no_telp' => $p->no_telp,
                ];
            })
        ]);
    }

    /**
     * CONTOH 2: Menampilkan detail pasien dengan role-based NIK
     * - Admin/Doctor/Nurse: Lihat NIK penuh
     * - Role lain: Lihat NIK ter-mask
     */
    public function show(int $id)
    {
        $pasien = Pasien::findOrFail($id);
        
        return view('pasien.show', [
            'pasien' => $pasien,
            'nik_display' => $pasien->nik_secure, // Otomatis sesuai role
            'can_view_full_nik' => $pasien->canAccessFullNik(),
        ]);
    }

    /**
     * CONTOH 3: API endpoint dengan NIK ter-mask
     * Untuk API public atau mobile app
     */
    public function apiIndex()
    {
        $pasien = Pasien::all();
        
        return response()->json([
            'success' => true,
            'data' => $pasien->map(function($p) {
                return [
                    'id' => $p->id,
                    'nama' => $p->nama,
                    'nik' => $p->nik_masked, // Selalu masked di API public
                    'alamat' => $p->alamat,
                    'tanggal_lahir' => $p->tanggal_lahir?->format('Y-m-d'),
                ];
            })
        ]);
    }

    /**
     * CONTOH 4: API endpoint dengan proteksi middleware
     * Hanya role tertentu yang bisa akses NIK penuh
     * 
     * Setup di routes/api.php:
     * Route::get('/pasien-full/{id}', [PasienSecureController::class, 'apiShowFull'])
     *     ->middleware(['auth:sanctum', 'check.nik.access']);
     */
    public function apiShowFull(int $id)
    {
        $pasien = Pasien::findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $pasien->id,
                'nama' => $pasien->nama,
                'nik' => $pasien->nik, // NIK penuh (terdekripsi)
                'alamat' => $pasien->alamat,
                'tanggal_lahir' => $pasien->tanggal_lahir?->format('Y-m-d'),
            ]
        ]);
    }

    /**
     * CONTOH 5: Menyimpan data pasien baru
     * NIK otomatis terenkripsi saat save
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nama_kk' => 'nullable|string|max:100',
            'nik' => 'nullable|string|size:16|unique:pasien,nik',
            'alamat' => 'required|string|max:255',
            'dukuh' => 'nullable|string|max:100',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',
            'no_telp' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        // NIK akan otomatis dienkripsi oleh mutator di Model
        $pasien = Pasien::create($validated);

        return redirect()
            ->route('pasien.show', $pasien->id)
            ->with('success', 'Data pasien berhasil disimpan');
    }

    /**
     * CONTOH 6: Update data pasien
     * NIK otomatis terenkripsi ulang jika diubah
     */
    public function update(Request $request, int $id)
    {
        $pasien = Pasien::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'nama_kk' => 'nullable|string|max:100',
            'nik' => 'nullable|string|size:16|unique:pasien,nik,' . $id,
            'alamat' => 'required|string|max:255',
            'dukuh' => 'nullable|string|max:100',
            'rt' => 'nullable|string|max:3',
            'rw' => 'nullable|string|max:3',
            'no_telp' => 'required|string|max:20',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
        ]);

        // NIK akan otomatis dienkripsi ulang jika ada perubahan
        $pasien->update($validated);

        return redirect()
            ->route('pasien.show', $pasien->id)
            ->with('success', 'Data pasien berhasil diperbarui');
    }

    /**
     * CONTOH 7: Export data untuk admin (dengan NIK penuh)
     * Proteksi dengan middleware check.nik.access
     * 
     * Setup di routes/web.php:
     * Route::get('/pasien-export', [PasienSecureController::class, 'export'])
     *     ->middleware(['auth', 'check.nik.access']);
     */
    public function export()
    {
        $pasien = Pasien::all();
        
        // Untuk admin, tampilkan NIK penuh
        return response()->json([
            'success' => true,
            'message' => 'Export untuk admin - NIK penuh',
            'data' => $pasien->map(function($p) {
                return [
                    'id' => $p->id,
                    'nama' => $p->nama,
                    'nik' => $p->nik, // NIK penuh (terdekripsi)
                    'alamat' => $p->alamat,
                    'no_telp' => $p->no_telp,
                ];
            })
        ]);
    }

    /**
     * CONTOH 8: Search pasien by NIK
     * Karena NIK terenkripsi, search harus pakai decrypt
     */
    public function searchByNik(Request $request)
    {
        $nikSearch = $request->input('nik');
        
        if (empty($nikSearch)) {
            return response()->json([
                'success' => false,
                'message' => 'NIK tidak boleh kosong'
            ], 400);
        }

        $normalized = Pasien::normalizeNik($nikSearch);
        if ($normalized === '' || !in_array(strlen($normalized), [4, 16], true)) {
            return response()->json([
                'success' => false,
                'message' => 'Format NIK tidak valid'
            ], 422);
        }

        if (strlen($normalized) === 16) {
            $nikHash = Pasien::makeNikHash($normalized);
            $pasien = Pasien::where('nik_hash', $nikHash)->get();
        } else {
            $pasien = Pasien::where('nik_last4', $normalized)->get();
        }

        return response()->json([
            'success' => true,
            'data' => $pasien->map(function($p) {
                return [
                    'id' => $p->id,
                    'nama' => $p->nama,
                    'nik' => $p->nik_secure, // Role-based
                    'alamat' => $p->alamat,
                ];
            })
        ]);
    }

    /**
     * CONTOH 9: Cetak kartu pasien (dengan validasi akses)
     */
    public function printCard(int $id)
    {
        $pasien = Pasien::findOrFail($id);
        
        // Tentukan apakah NIK ditampilkan penuh atau mask
        $nikDisplay = $pasien->canAccessFullNik() 
            ? $pasien->nik 
            : $pasien->nik_masked;
        
        return view('pasien.card', [
            'pasien' => $pasien,
            'nik_display' => $nikDisplay,
        ]);
    }

    /**
     * CONTOH 10: View audit trail untuk NIK tertentu
     * Khusus untuk admin
     */
    public function viewAuditTrail(int $id)
    {
        // Cek apakah user adalah admin
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat melihat audit trail');
        }

        $pasien = Pasien::findOrFail($id);
        
        // Baca log file dan filter untuk pasien ini
        $logFile = storage_path('logs/laravel.log');
        $logs = [];
        
        if (file_exists($logFile)) {
            $content = file_get_contents($logFile);
            $lines = explode("\n", $content);
            
            foreach ($lines as $line) {
                if (strpos($line, 'NIK Access Log') !== false && 
                    strpos($line, "pasien_id\":$id") !== false) {
                    $logs[] = $line;
                }
            }
        }
        
        return view('pasien.audit-trail', [
            'pasien' => $pasien,
            'logs' => array_reverse(array_slice($logs, -50)), // 50 log terakhir
        ]);
    }
}
