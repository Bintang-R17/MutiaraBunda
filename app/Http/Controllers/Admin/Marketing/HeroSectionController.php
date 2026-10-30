<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;

use App\Models\HeroSection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroSectionController extends Controller
{
    public function index()
    {
        $heroSections = HeroSection::latest()->paginate(10);
        return view('Admin.marketing.hero.index', compact('heroSections'));
    }

    public function create()
    {
        return view('Admin.marketing.hero.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'highlighted_text' => 'nullable|string|max:255',
            'description' => 'required|string',
            'primary_button_text' => 'required|string|max:100',
            'primary_button_link' => 'required|string|max:255',
            'secondary_button_text' => 'required|string|max:100',
            'secondary_button_link' => 'nullable|string|max:255',
            'badge_1_text' => 'nullable|string|max:100',
            'badge_2_text' => 'nullable|string|max:100',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'clinic_experience' => 'nullable|string|max:50',
            'doctors_count' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        // Handle image upload
        if ($request->hasFile('hero_image')) {
            $imagePath = $request->file('hero_image')->store('hero', 'public');
            $validated['hero_image'] = $imagePath;
        }

        // If this section is set as active, deactivate others
        if ($validated['is_active']) {
            HeroSection::where('is_active', true)->update(['is_active' => false]);
        }

        HeroSection::create($validated);

        return redirect()->route('management.hero.index')
            ->with('success', 'Hero Section berhasil ditambahkan.');
    }

    public function show(HeroSection $hero)
    {
        return view('Admin.marketing.hero.show', compact('hero'));
    }

    public function edit(HeroSection $hero)
    {
        return view('Admin.marketing.hero.edit', compact('hero'));
    }

    public function update(Request $request, HeroSection $hero)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'highlighted_text' => 'nullable|string|max:255',
            'description' => 'required|string',
            'primary_button_text' => 'required|string|max:100',
            'primary_button_link' => 'required|string|max:255',
            'secondary_button_text' => 'required|string|max:100',
            'secondary_button_link' => 'nullable|string|max:255',
            'badge_1_text' => 'nullable|string|max:100',
            'badge_2_text' => 'nullable|string|max:100',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'clinic_experience' => 'nullable|string|max:50',
            'doctors_count' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        // Handle image upload
        if ($request->hasFile('hero_image')) {
            // Delete old image
            if ($hero->hero_image) {
                Storage::disk('public')->delete($hero->hero_image);
            }
            
            $imagePath = $request->file('hero_image')->store('hero', 'public');
            $validated['hero_image'] = $imagePath;
        }

        // If this section is set as active, deactivate others
        if ($validated['is_active'] && !$hero->is_active) {
            HeroSection::where('is_active', true)->update(['is_active' => false]);
        }

        $hero->update($validated);

        return redirect()->route('management.hero.index')
            ->with('success', 'Hero Section berhasil diupdate.');
    }

    public function destroy(HeroSection $hero)
    {
        // Delete image if exists
        if ($hero->hero_image) {
            Storage::disk('public')->delete($hero->hero_image);
        }

        $hero->delete();

        return redirect()->route('management.hero.index')
            ->with('success', 'Hero Section berhasil dihapus.');
    }

    public function toggleActive(HeroSection $hero)
    {
        if (!$hero->is_active) {
            // Deactivate all other sections
            HeroSection::where('is_active', true)->update(['is_active' => false]);
        }

        $hero->is_active = !$hero->is_active;
        $hero->save();

        $status = $hero->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('management.hero.index')
            ->with('success', "Hero Section berhasil {$status}.");
    }
}
