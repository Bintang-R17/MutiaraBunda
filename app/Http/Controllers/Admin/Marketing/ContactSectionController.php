<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;

use App\Models\ContactSection;
use Illuminate\Http\Request;

class ContactSectionController extends Controller
{
    public function index()
    {
        $contactSections = ContactSection::latest()->paginate(10);
        return view('Admin.marketing.contact.index', compact('contactSections'));
    }

    public function create()
    {
        return view('Admin.marketing.contact.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'phone' => 'required|string|max:50',
            'phone_alt' => 'nullable|string|max:50',
            'email' => 'required|email|max:255',
            'email_alt' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:50',
            'operating_hours' => 'nullable|string',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'youtube' => 'nullable|url',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        // Build social_media array
        $validated['social_media'] = array_filter([
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'twitter' => $request->twitter,
            'youtube' => $request->youtube,
        ]);

        // Remove individual social media fields
        unset($validated['facebook'], $validated['instagram'], $validated['twitter'], $validated['youtube']);

        // If this section is set as active, deactivate others
        if ($validated['is_active']) {
            ContactSection::where('is_active', true)->update(['is_active' => false]);
        }

        ContactSection::create($validated);

        return redirect()->route('management.contact.index')
            ->with('success', 'Section Contact berhasil ditambahkan.');
    }

    public function show(ContactSection $contact)
    {
        return view('Admin.marketing.contact.show', compact('contact'));
    }

    public function edit(ContactSection $contact)
    {
        return view('Admin.marketing.contact.edit', compact('contact'));
    }

    public function update(Request $request, ContactSection $contact)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string',
            'phone' => 'required|string|max:50',
            'phone_alt' => 'nullable|string|max:50',
            'email' => 'required|email|max:255',
            'email_alt' => 'nullable|email|max:255',
            'whatsapp' => 'nullable|string|max:50',
            'operating_hours' => 'nullable|string',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'youtube' => 'nullable|url',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');
        
        // Build social_media array
        $validated['social_media'] = array_filter([
            'facebook' => $request->facebook,
            'instagram' => $request->instagram,
            'twitter' => $request->twitter,
            'youtube' => $request->youtube,
        ]);

        // Remove individual social media fields
        unset($validated['facebook'], $validated['instagram'], $validated['twitter'], $validated['youtube']);

        // If this section is set as active, deactivate others
        if ($validated['is_active']) {
            ContactSection::where('is_active', true)
                ->where('id', '!=', $contact->id)
                ->update(['is_active' => false]);
        }

        $contact->update($validated);

        return redirect()->route('management.contact.index')
            ->with('success', 'Section Contact berhasil diperbarui.');
    }

    public function destroy(ContactSection $contact)
    {
        $contact->delete();

        return redirect()->route('management.contact.index')
            ->with('success', 'Section Contact berhasil dihapus.');
    }

    public function toggleActive(ContactSection $contact)
    {
        if (!$contact->is_active) {
            ContactSection::where('is_active', true)->update(['is_active' => false]);
            $contact->update(['is_active' => true]);
            $message = 'Section Contact berhasil diaktifkan.';
        } else {
            $contact->update(['is_active' => false]);
            $message = 'Section Contact berhasil dinonaktifkan.';
        }

        return redirect()->back()->with('success', $message);
    }
}
