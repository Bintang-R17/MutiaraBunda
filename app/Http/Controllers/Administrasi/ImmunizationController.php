<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ImmunizationRegistration;

/**
 * Riwayat registrasi imunisasi lama (hanya baca).
 * Imunisasi baru dicatat lewat modul Pemeriksaan.
 */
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
}
