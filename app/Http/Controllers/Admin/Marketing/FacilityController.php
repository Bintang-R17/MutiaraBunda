<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;

use App\Models\Facility;
use App\Support\Media;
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
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|' . Media::IMAGE_RULE,
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $validated['display_order'] ?? 0;
        $validated['icon'] = $validated['icon'] ?? '';
        $validated['image'] = $request->hasFile('image') ? Media::store($request->file('image'), 'facilities') : null;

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
            'icon' => 'nullable|string|max:255',
            'image' => 'nullable|' . Media::IMAGE_RULE,
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'display_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['display_order'] = $validated['display_order'] ?? $facility->display_order;
        $validated['icon'] = $validated['icon'] ?? '';
        $validated['image'] = Media::fromRequest($request, 'image', $facility->image, 'facilities');

        $facility->update($validated);

        return redirect()->route('management.facilities.index')
            ->with('success', 'Fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility)
    {
        Media::delete($facility->image);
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
