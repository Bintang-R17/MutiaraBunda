<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = Faq::ordered()->paginate(15);

        return view('Admin.marketing.faqs.index', compact('faqs'));
    }

    public function create()
    {
        $faq = new Faq(['is_active' => true, 'display_order' => (int) Faq::max('display_order') + 1]);

        return view('Admin.marketing.faqs.form', compact('faq'));
    }

    public function store(Request $request)
    {
        Faq::create($this->validated($request));

        return redirect()->route('management.faqs.index')
            ->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function edit(Faq $faq)
    {
        return view('Admin.marketing.faqs.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq)
    {
        $faq->update($this->validated($request));

        return redirect()->route('management.faqs.index')
            ->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroy(Faq $faq)
    {
        $faq->delete();

        return redirect()->route('management.faqs.index')
            ->with('success', 'Pertanyaan berhasil dihapus.');
    }

    public function toggleActive(Faq $faq)
    {
        $faq->update(['is_active' => ! $faq->is_active]);

        return back()->with('success', $faq->is_active
            ? 'Pertanyaan ditampilkan di landing page.'
            : 'Pertanyaan disembunyikan dari landing page.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string|max:3000',
            'display_order' => 'nullable|integer|min:0',
        ]);

        $data['display_order'] = $data['display_order'] ?? 0;
        $data['is_active'] = $request->has('is_active');

        return $data;
    }
}
