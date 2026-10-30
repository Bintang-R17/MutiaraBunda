<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;

use App\Models\AboutSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $aboutSections = AboutSection::latest()->paginate(10);
        return view('Admin.marketing.about.index', compact('aboutSections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.marketing.about.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'lead_text' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'patients_count' => 'required|integer|min:0',
            'doctors_count' => 'required|integer|min:0',
            'experience_years' => 'required|integer|min:0',
            'service_24h' => 'nullable|boolean',
            'professional_team' => 'nullable|boolean',
            'modern_equipment' => 'nullable|boolean',
            'clean_environment' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('about-sections', 'public');
            $validated['image_path'] = 'storage/' . $imagePath;
        }

        // Convert checkbox to boolean
        $validated['service_24h'] = $request->has('service_24h');
        $validated['professional_team'] = $request->has('professional_team');
        $validated['modern_equipment'] = $request->has('modern_equipment');
        $validated['clean_environment'] = $request->has('clean_environment');
        $validated['is_active'] = $request->has('is_active');

        // If this section is set as active, deactivate others
        if ($validated['is_active']) {
            AboutSection::where('is_active', true)->update(['is_active' => false]);
        }

        AboutSection::create($validated);

        return redirect()->route('management.about.index')
            ->with('success', 'Section About berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AboutSection $about)
    {
        return view('Admin.marketing.about.show', compact('about'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AboutSection $about)
    {
        return view('Admin.marketing.about.edit', compact('about'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AboutSection $about)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'lead_text' => 'required|string',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'patients_count' => 'required|integer|min:0',
            'doctors_count' => 'required|integer|min:0',
            'experience_years' => 'required|integer|min:0',
            'service_24h' => 'nullable|boolean',
            'professional_team' => 'nullable|boolean',
            'modern_equipment' => 'nullable|boolean',
            'clean_environment' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($about->image_path && Storage::disk('public')->exists(str_replace('storage/', '', $about->image_path))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $about->image_path));
            }
            
            $imagePath = $request->file('image')->store('about-sections', 'public');
            $validated['image_path'] = 'storage/' . $imagePath;
        }

        // Convert checkbox to boolean
        $validated['service_24h'] = $request->has('service_24h');
        $validated['professional_team'] = $request->has('professional_team');
        $validated['modern_equipment'] = $request->has('modern_equipment');
        $validated['clean_environment'] = $request->has('clean_environment');
        $validated['is_active'] = $request->has('is_active');

        // If this section is set as active, deactivate others
        if ($validated['is_active']) {
            AboutSection::where('is_active', true)
                ->where('id', '!=', $about->id)
                ->update(['is_active' => false]);
        }

        $about->update($validated);

        return redirect()->route('management.about.index')
            ->with('success', 'Section About berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AboutSection $about)
    {
        // Delete image if exists
        if ($about->image_path && Storage::disk('public')->exists(str_replace('storage/', '', $about->image_path))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $about->image_path));
        }

        $about->delete();

        return redirect()->route('management.about.index')
            ->with('success', 'Section About berhasil dihapus.');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(AboutSection $about)
    {
        if (!$about->is_active) {
            // Deactivate all other sections
            AboutSection::where('is_active', true)->update(['is_active' => false]);
            $about->update(['is_active' => true]);
            $message = 'Section About berhasil diaktifkan.';
        } else {
            $about->update(['is_active' => false]);
            $message = 'Section About berhasil dinonaktifkan.';
        }

        return redirect()->back()->with('success', $message);
    }
}
