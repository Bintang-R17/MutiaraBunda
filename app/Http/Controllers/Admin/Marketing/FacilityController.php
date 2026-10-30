<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;

use App\Models\Facility;
use Illuminate\Http\Request;

class FacilityController extends Controller
{
    public function index()
    {
        $facilities = Facility::orderBy('display_order')->orderBy('id')->paginate(10);
        return view('Admin.marketing.facilities.index', compact('facilities'));
    }

    public function create()
    {
        return view('Admin.marketing.facilities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $validated['display_order'] ?? 0;

        Facility::create($validated);

        return redirect()->route('management.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }

    public function show(Facility $facility)
    {
        return view('Admin.marketing.facilities.show', compact('facility'));
    }

    public function edit(Facility $facility)
    {
        return view('Admin.marketing.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility)
    {
        $validated = $request->validate([
            'icon' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $validated['display_order'] ?? $facility->display_order;

        $facility->update($validated);

        return redirect()->route('management.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        $facility->delete();

        return redirect()->route('management.facilities.index')
            ->with('success', 'Fasilitas berhasil dihapus.');
    }

    public function toggleActive(Facility $facility)
    {
        $facility->update(['is_active' => !$facility->is_active]);
        $message = $facility->is_active ? 'Fasilitas berhasil diaktifkan.' : 'Fasilitas berhasil dinonaktifkan.';

        return redirect()->back()->with('success', $message);
    }
}
