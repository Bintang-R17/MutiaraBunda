<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teams = Team::orderBy('display_order')->orderBy('name')->paginate(10);
        return view('Admin.marketing.team.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('Admin.marketing.team.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'speciality' => 'required|string|max:255',
            'experience' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'schedule' => 'nullable|array',
            'schedule.*.day' => 'nullable|string|max:50',
            'schedule.*.start' => 'nullable|string|max:20',
            'schedule.*.end' => 'nullable|string|max:20',
            'education' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'boolean',
            'display_order' => 'integer|min:0',
        ]);

        $validated['schedule'] = $this->normalizeSchedule($request->input('schedule', []));

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('teams', 'public');
        }

        Team::create($validated);

        return redirect()->route('management.marketing.team.index')
            ->with('success', 'Tim berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team)
    {
        return view('Admin.marketing.team.show', compact('team'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team)
    {
        return view('Admin.marketing.team.edit', compact('team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'speciality' => 'required|string|max:255',
            'experience' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'schedule' => 'nullable|array',
            'schedule.*.day' => 'nullable|string|max:50',
            'schedule.*.start' => 'nullable|string|max:20',
            'schedule.*.end' => 'nullable|string|max:20',
            'education' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'is_active' => 'boolean',
            'display_order' => 'integer|min:0',
        ]);

        $validated['schedule'] = $this->normalizeSchedule($request->input('schedule', []));

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($team->photo) {
                Storage::disk('public')->delete($team->photo);
            }
            $validated['photo'] = $request->file('photo')->store('teams', 'public');
        }

        $team->update($validated);

        return redirect()->route('management.marketing.team.index')
            ->with('success', 'Tim berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team)
    {
        // Delete photo
        if ($team->photo) {
            Storage::disk('public')->delete($team->photo);
        }

        $team->delete();

        return redirect()->route('management.marketing.team.index')
            ->with('success', 'Tim berhasil dihapus.');
    }

    private function normalizeSchedule($schedule): string
    {
        if (!is_array($schedule)) {
            return '';
        }

        $cleanSchedule = [];

        foreach ($schedule as $entry) {
            if (!is_array($entry)) {
                continue;
            }

            $day = trim((string) ($entry['day'] ?? ''));
            $start = trim((string) ($entry['start'] ?? ''));
            $end = trim((string) ($entry['end'] ?? ''));

            if ($day === '' && $start === '' && $end === '') {
                continue;
            }

            $cleanSchedule[] = [
                'day' => $day,
                'start' => $start,
                'end' => $end,
            ];
        }

        return $cleanSchedule ? json_encode($cleanSchedule, JSON_UNESCAPED_UNICODE) : '';
    }
}
