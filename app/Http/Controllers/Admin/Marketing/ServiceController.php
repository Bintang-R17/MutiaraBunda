<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('display_order')->paginate(10);
        return view('admin.marketing.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.marketing.services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'icon' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'display_order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        Service::create($validated);

        return redirect()->route('management.services.index')
            ->with('success', 'Service berhasil ditambahkan.');
    }

    public function show(Service $service)
    {
        return view('admin.marketing.services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        return view('admin.marketing.services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'icon' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'display_order' => 'required|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $service->update($validated);

        return redirect()->route('management.services.index')
            ->with('success', 'Service berhasil diupdate.');
    }

    public function destroy(Service $service)
    {
        $service->delete();

        return redirect()->route('management.services.index')
            ->with('success', 'Service berhasil dihapus.');
    }

    public function toggleActive(Service $service)
    {
        $service->is_active = !$service->is_active;
        $service->save();

        $status = $service->is_active ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('management.services.index')
            ->with('success', "Service berhasil {$status}.");
    }
}
