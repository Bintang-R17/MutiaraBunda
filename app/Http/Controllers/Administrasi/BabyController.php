<?php

namespace App\Http\Controllers\Administrasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Baby;

/**
 * Data bayi (hanya baca). Bayi baru tercatat lewat modul Pemeriksaan.
 */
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
     * Display the specified baby
     */
    public function show(string $id)
    {
        $baby = Baby::with('immunizationRegistrations.vaccines')->findOrFail($id);

        return view('Receptionist.bayi.show', compact('baby'));
    }
}
