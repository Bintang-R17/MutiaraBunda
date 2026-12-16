<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use App\Support\Media;

class SiteSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $siteSettings = SiteSetting::latest()->paginate(10);
        return view('Admin.marketing.site-settings.index', compact('siteSettings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.marketing.site-settings.create');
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
            'favicon' => 'nullable|file|mimes:ico,png|max:512',
            'building_photo' => 'nullable|' . Media::IMAGE_RULE,
            'phone' => 'nullable|string|max:20',
            'phone_alt' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'email_alt' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:255', // nomor atau link wa.me; landing mengambil digitnya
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

        $validated['logo_path'] = $request->hasFile('logo') ? Media::store($request->file('logo'), 'site-settings/logo') : null;
        $validated['favicon_path'] = $request->hasFile('favicon') ? Media::store($request->file('favicon'), 'site-settings/favicon') : null;
        $validated['building_photo'] = $request->hasFile('building_photo') ? Media::store($request->file('building_photo'), 'site-settings/building') : null;
        unset($validated['logo'], $validated['favicon']);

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
        return view('Admin.marketing.site-settings.show', compact('siteSetting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SiteSetting $siteSetting)
    {
        return view('Admin.marketing.site-settings.edit', compact('siteSetting'));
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
            'favicon' => 'nullable|file|mimes:ico,png|max:512',
            'building_photo' => 'nullable|' . Media::IMAGE_RULE,
            'phone' => 'nullable|string|max:20',
            'phone_alt' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'email_alt' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:255', // nomor atau link wa.me; landing mengambil digitnya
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

        $validated['logo_path'] = Media::fromRequest($request, 'logo', $siteSetting->logo_path, 'site-settings/logo');
        $validated['favicon_path'] = Media::fromRequest($request, 'favicon', $siteSetting->favicon_path, 'site-settings/favicon');
        $validated['building_photo'] = Media::fromRequest($request, 'building_photo', $siteSetting->building_photo, 'site-settings/building');
        unset($validated['logo'], $validated['favicon']);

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
        Media::delete($siteSetting->logo_path);
        Media::delete($siteSetting->favicon_path);
        Media::delete($siteSetting->building_photo);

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
