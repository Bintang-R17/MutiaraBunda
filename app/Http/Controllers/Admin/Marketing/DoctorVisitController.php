<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;
use App\Models\DoctorVisit;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DoctorVisitController extends Controller
{
    private const FOLDER = 'doctor-visits';

    public function index()
    {
        $visits = DoctorVisit::orderByDesc('visit_date')->orderBy('start_time')->paginate(15);

        return view('Admin.marketing.doctor-visits.index', compact('visits'));
    }

    public function create()
    {
        $visit = new DoctorVisit(['is_active' => true]);

        $latest = DoctorVisit::latest('visit_date')->first();
        if ($latest) {
            $visit->fill($latest->only(['doctor_name', 'doctor_title', 'start_time', 'end_time', 'services']));
            $visit->photo = $latest->photo;
        }

        return view('Admin.marketing.doctor-visits.form', compact('visit'));
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['photo'] = $request->hasFile('photo')
            ? Media::store($request->file('photo'), self::FOLDER)
            : ($request->boolean('remove_photo') ? null : $request->input('copy_photo'));

        DoctorVisit::create($data);

        return redirect()->route('management.doctor-visits.index')
            ->with('success', 'Jadwal kunjungan dokter berhasil ditambahkan.');
    }

    public function edit(DoctorVisit $doctorVisit)
    {
        return view('Admin.marketing.doctor-visits.form', ['visit' => $doctorVisit]);
    }

    public function update(Request $request, DoctorVisit $doctorVisit)
    {
        $data = $this->validated($request);
        $data['photo'] = $this->photoFor($request, $doctorVisit);

        $doctorVisit->update($data);

        return redirect()->route('management.doctor-visits.index')
            ->with('success', 'Jadwal kunjungan dokter berhasil diperbarui.');
    }

    public function destroy(DoctorVisit $doctorVisit)
    {
        $photo = $doctorVisit->photo;
        $doctorVisit->delete();

        // Foto dokter dipakai bersama beberapa jadwal; hapus file hanya bila tak dipakai lagi.
        if ($photo && ! DoctorVisit::where('photo', $photo)->exists()) {
            Media::delete($photo);
        }

        return redirect()->route('management.doctor-visits.index')
            ->with('success', 'Jadwal kunjungan dokter berhasil dihapus.');
    }

    public function toggleActive(DoctorVisit $doctorVisit)
    {
        $doctorVisit->update(['is_active' => ! $doctorVisit->is_active]);

        return back()->with('success', $doctorVisit->is_active
            ? 'Jadwal ditampilkan di landing page.'
            : 'Jadwal disembunyikan dari landing page.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'doctor_name' => 'required|string|max:255',
            'doctor_title' => 'nullable|string|max:255',
            'visit_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'services' => 'nullable|string|max:255',
            'note' => 'nullable|string|max:255',
            'photo' => 'nullable|' . Media::IMAGE_RULE,
            // Hanya boleh menyalin foto yang memang sudah dipakai jadwal lain.
            'copy_photo' => ['nullable', 'string', Rule::exists('doctor_visits', 'photo')],
        ]);

        unset($data['photo'], $data['copy_photo']);
        $data['is_active'] = $request->has('is_active');

        return $data;
    }

    private function photoFor(Request $request, DoctorVisit $visit): ?string
    {
        $shared = $visit->photo
            && DoctorVisit::where('photo', $visit->photo)->whereKeyNot($visit->getKey())->exists();

        if ($request->hasFile('photo')) {
            return $shared
                ? Media::store($request->file('photo'), self::FOLDER)
                : Media::replace($visit->photo, $request->file('photo'), self::FOLDER);
        }

        if ($request->boolean('remove_photo')) {
            if (! $shared) {
                Media::delete($visit->photo);
            }

            return null;
        }

        return $visit->photo;
    }
}
