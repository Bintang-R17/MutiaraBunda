<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Treatment;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TreatmentController extends Controller
{
    private const FOLDER = 'treatments';

    public function index(Request $request)
    {
        $category = $request->query('category');

        $treatments = Treatment::query()
            ->when(array_key_exists((string) $category, Treatment::CATEGORIES), fn ($q) => $q->where('category', $category))
            ->orderBy('category')
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('Admin.marketing.treatments.index', [
            'treatments' => $treatments,
            'categories' => Treatment::CATEGORIES,
            'category' => $category,
        ]);
    }

    public function create(Request $request)
    {
        $treatment = new Treatment([
            'is_active' => true,
            'category' => $request->query('category', 'spa_mom'),
            'display_order' => 0,
        ]);

        return view('Admin.marketing.treatments.form', [
            'treatment' => $treatment,
            'categories' => Treatment::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['image'] = $request->hasFile('image') ? Media::store($request->file('image'), self::FOLDER) : null;

        Treatment::create($data);

        return redirect()->route('management.treatments.index', ['category' => $data['category']])
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Treatment $treatment)
    {
        return view('Admin.marketing.treatments.form', [
            'treatment' => $treatment,
            'categories' => Treatment::CATEGORIES,
        ]);
    }

    public function update(Request $request, Treatment $treatment)
    {
        $data = $this->validated($request);
        $data['image'] = Media::fromRequest($request, 'image', $treatment->image, self::FOLDER);

        $treatment->update($data);

        return redirect()->route('management.treatments.index', ['category' => $data['category']])
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Treatment $treatment)
    {
        Media::delete($treatment->image);
        $treatment->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    public function toggleActive(Treatment $treatment)
    {
        $treatment->update(['is_active' => ! $treatment->is_active]);

        return back()->with('success', $treatment->is_active
            ? 'Layanan ditampilkan di landing page.'
            : 'Layanan disembunyikan dari landing page.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys(Treatment::CATEGORIES))],
            'name' => 'required|string|max:255',
            'audience' => 'nullable|string|max:255',
            'duration_minutes' => 'nullable|integer|min:1|max:600',
            'price' => 'nullable|integer|min:0|max:100000000',
            'schedule' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'display_order' => 'nullable|integer|min:0',
            'image' => 'nullable|' . Media::IMAGE_RULE,
        ]);

        unset($data['image']);
        $data['display_order'] = $data['display_order'] ?? 0;
        $data['is_active'] = $request->has('is_active');

        return $data;
    }
}
