<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ImmunizationRegistration;
use App\Models\ImmunizationVaccine;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ImmunizationController extends Controller
{
    /**
     * Display a listing of immunization registrations
     */
    public function index(Request $request)
    {
        $query = ImmunizationRegistration::with(['baby', 'petugasRegistrasi', 'vaccines']);
        $status = $request->input('status');
        $tanggal = $request->input('tanggal');

        // Filter by status
        if ($status !== null && $status !== '') {
            $query->where('status', $status);
        }

        // Filter by date
        if ($tanggal !== null && $tanggal !== '') {
            $query->whereDate('tanggal_registrasi', $tanggal);
        }

        // Order by terbaru
        $registrations = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('Receptionist.imunisasi.index', compact('registrations'));
    }

    /**
     * Show the form for creating a new registration
     */
    public function create()
    {
        $jenisVaksin = ImmunizationVaccine::jenisVaksinList();
        return view('Receptionist.imunisasi.create', compact('jenisVaksin'));
    }

    /**
     * Store a newly created registration
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'baby_id' => 'required|exists:babies,id',
            'tanggal_registrasi' => 'required|date',
            'vaccines' => 'required|array|min:1',
            'vaccines.*.jenis_vaksin' => 'required|string',
            'vaccines.*.dosis_ke' => 'required|integer|min:1',
        ], [
            'baby_id.required' => 'Bayi harus dipilih',
            'baby_id.exists' => 'Data bayi tidak ditemukan',
            'tanggal_registrasi.required' => 'Tanggal registrasi harus diisi',
            'vaccines.required' => 'Minimal harus ada 1 vaksin',
            'vaccines.min' => 'Minimal harus ada 1 vaksin',
            'vaccines.*.jenis_vaksin.required' => 'Jenis vaksin harus dipilih',
            'vaccines.*.dosis_ke.required' => 'Dosis ke- harus diisi',
        ]);

        DB::beginTransaction();

        try {
            // Generate nomor antrian
            $nomorAntrian = ImmunizationRegistration::generateNomorAntrian();

            // Create registration
            $registration = ImmunizationRegistration::create([
                'baby_id' => $validated['baby_id'],
                'tanggal_registrasi' => $validated['tanggal_registrasi'],
                'nomor_antrian' => $nomorAntrian,
                'status' => 'pending',
                'petugas_registrasi' => Auth::id(),
            ]);

            // Create vaccines
            foreach ($validated['vaccines'] as $vaccineData) {
                ImmunizationVaccine::create([
                    'immunization_registration_id' => $registration->id,
                    'jenis_vaksin' => $vaccineData['jenis_vaksin'],
                    'dosis_ke' => $vaccineData['dosis_ke'],
                ]);
            }

            DB::commit();

            return redirect()
                ->route('administrasi.imunisasi.show', $registration->id)
                ->with('success', "Registrasi vaksinasi berhasil! Nomor antrian: {$nomorAntrian}");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal menyimpan registrasi: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified registration
     */
    public function show(string $id)
    {
        $registration = ImmunizationRegistration::with([
            'baby',
            'petugasRegistrasi',
            'petugasVaksinasi',
            'vaccines'
        ])->findOrFail($id);

        return view('Receptionist.imunisasi.show', compact('registration'));
    }

    /**
     * Show form to process vaccination (fill price & notes)
     */
    public function proses(string $id)
    {
        $registration = ImmunizationRegistration::with(['baby', 'vaccines'])
            ->where('status', 'pending')
            ->findOrFail($id);

        return view('Receptionist.imunisasi.proses', compact('registration'));
    }

    /**
     * Update vaccination process (complete vaccines and change status)
     */
    public function updateProses(Request $request, string $id)
    {
        $registration = ImmunizationRegistration::where('status', 'pending')->findOrFail($id);

        $validated = $request->validate([
            'vaccines' => 'required|array',
            'vaccines.*.id' => 'required|exists:immunization_vaccines,id',
            'vaccines.*.harga' => 'required|numeric|min:0',
            'vaccines.*.lokasi_suntik' => 'nullable|string',
            'vaccines.*.catatan' => 'nullable|string',
        ], [
            'vaccines.required' => 'Data vaksin tidak ditemukan',
            'vaccines.*.harga.required' => 'Harga vaksin harus diisi',
            'vaccines.*.harga.numeric' => 'Harga harus berupa angka',
        ]);

        DB::beginTransaction();

        try {
            // Update each vaccine
            foreach ($validated['vaccines'] as $vaccineData) {
                ImmunizationVaccine::where('id', $vaccineData['id'])
                    ->update([
                        'harga' => $vaccineData['harga'],
                        'lokasi_suntik' => $vaccineData['lokasi_suntik'] ?? null,
                        'catatan' => $vaccineData['catatan'] ?? null,
                    ]);
            }

            // Update registration status to completed
            $registration->update([
                'status' => 'completed',
                'petugas_vaksinasi' => Auth::id(),
                'waktu_selesai' => Carbon::now(),
            ]);

            DB::commit();

            return redirect()
                ->route('administrasi.imunisasi.show', $registration->id)
                ->with('success', 'Vaksinasi berhasil diselesaikan!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', 'Gagal menyelesaikan vaksinasi: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Optional: implement edit if needed
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Optional: implement update if needed
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $registration = ImmunizationRegistration::findOrFail($id);

        // Only allow delete if status is pending
        if ($registration->status === 'completed') {
            return back()->with('error', 'Tidak dapat menghapus registrasi yang sudah selesai');
        }

        $registration->delete();

        return redirect()
            ->route('administrasi.imunisasi.index')
            ->with('success', 'Registrasi vaksinasi berhasil dihapus');
    }
}
