<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SiteSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siteSettings = SiteSetting::latest()->paginate(10);
        return view('admin.marketing.site-settings.index', compact('siteSettings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.marketing.site-settings.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_subtitle' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:512',
            'phone' => 'nullable|string|max:20',
            'phone_alt' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'email_alt' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'google_maps_url' => 'nullable|url',
            'google_maps_embed' => 'nullable|string',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'youtube' => 'nullable|url',
            'footer_text' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('site-settings/logo', 'public');
            $validated['logo_path'] = 'storage/' . $logoPath;
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            $faviconPath = $request->file('favicon')->store('site-settings/favicon', 'public');
            $validated['favicon_path'] = 'storage/' . $faviconPath;
        }

        // Set social media as JSON
        $validated['social_media'] = [
            'facebook' => $request->input('facebook'),
            'instagram' => $request->input('instagram'),
            'twitter' => $request->input('twitter'),
            'youtube' => $request->input('youtube'),
        ];

        // Convert checkbox to boolean
        $validated['is_active'] = $request->has('is_active');

        // If this setting is set as active, deactivate others
        if ($validated['is_active']) {
            SiteSetting::where('is_active', true)->update(['is_active' => false]);
        }

        SiteSetting::create($validated);

        return redirect()->route('management.site-settings.index')
            ->with('success', 'Site Settings berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SiteSetting $siteSetting)
    {
        return view('admin.marketing.site-settings.show', compact('siteSetting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SiteSetting $siteSetting)
    {
        return view('admin.marketing.site-settings.edit', compact('siteSetting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SiteSetting $siteSetting)
    {
        $validated = $request->validate([
            'site_name' => 'required|string|max:255',
            'site_subtitle' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'favicon' => 'nullable|image|mimes:ico,png|max:512',
            'phone' => 'nullable|string|max:20',
            'phone_alt' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'email_alt' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'google_maps_url' => 'nullable|url',
            'google_maps_embed' => 'nullable|string',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'youtube' => 'nullable|url',
            'footer_text' => 'nullable|string',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo
            if ($siteSetting->logo_path && Storage::disk('public')->exists(str_replace('storage/', '', $siteSetting->logo_path))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $siteSetting->logo_path));
            }
            
            $logoPath = $request->file('logo')->store('site-settings/logo', 'public');
            $validated['logo_path'] = 'storage/' . $logoPath;
        }

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            // Delete old favicon
            if ($siteSetting->favicon_path && Storage::disk('public')->exists(str_replace('storage/', '', $siteSetting->favicon_path))) {
                Storage::disk('public')->delete(str_replace('storage/', '', $siteSetting->favicon_path));
            }
            
            $faviconPath = $request->file('favicon')->store('site-settings/favicon', 'public');
            $validated['favicon_path'] = 'storage/' . $faviconPath;
        }

        // Set social media as JSON
        $validated['social_media'] = [
            'facebook' => $request->input('facebook'),
            'instagram' => $request->input('instagram'),
            'twitter' => $request->input('twitter'),
            'youtube' => $request->input('youtube'),
        ];

        // Convert checkbox to boolean
        $validated['is_active'] = $request->has('is_active');

        // If this setting is set as active, deactivate others
        if ($validated['is_active']) {
            SiteSetting::where('is_active', true)
                ->where('id', '!=', $siteSetting->id)
                ->update(['is_active' => false]);
        }

        $siteSetting->update($validated);

        return redirect()->route('management.site-settings.index')
            ->with('success', 'Site Settings berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SiteSetting $siteSetting)
    {
        // Delete logo if exists
        if ($siteSetting->logo_path && Storage::disk('public')->exists(str_replace('storage/', '', $siteSetting->logo_path))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $siteSetting->logo_path));
        }

        // Delete favicon if exists
        if ($siteSetting->favicon_path && Storage::disk('public')->exists(str_replace('storage/', '', $siteSetting->favicon_path))) {
            Storage::disk('public')->delete(str_replace('storage/', '', $siteSetting->favicon_path));
        }

        $siteSetting->delete();

        return redirect()->route('management.site-settings.index')
            ->with('success', 'Site Settings berhasil dihapus.');
    }

    /**
     * Toggle active status
     */
    public function toggleActive(SiteSetting $siteSetting)
    {
        if (!$siteSetting->is_active) {
            // Deactivate all other settings
            SiteSetting::where('is_active', true)->update(['is_active' => false]);
            $siteSetting->update(['is_active' => true]);
            $message = 'Site Settings berhasil diaktifkan.';
        } else {
            $siteSetting->update(['is_active' => false]);
            $message = 'Site Settings berhasil dinonaktifkan.';
        }

        return redirect()->back()->with('success', $message);
    }
}
