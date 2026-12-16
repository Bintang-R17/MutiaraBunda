<?php

namespace App\Http\Controllers\Admin\Marketing;

use App\Http\Controllers\Controller;
use App\Models\GalleryPost;
use App\Support\Media;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryPostController extends Controller
{
    private const FOLDER = 'gallery';

    public function index()
    {
        $posts = GalleryPost::latestFirst()->paginate(12);

        return view('Admin.marketing.gallery.index', compact('posts'));
    }

    public function create()
    {
        $post = new GalleryPost(['is_active' => true, 'category' => GalleryPost::CATEGORIES[0], 'taken_on' => now()]);

        return view('Admin.marketing.gallery.form', ['post' => $post, 'categories' => GalleryPost::CATEGORIES]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = Media::store($request->file('image'), self::FOLDER);

        GalleryPost::create($data);

        return redirect()->route('management.gallery.index')
            ->with('success', 'Foto berhasil ditambahkan ke galeri.');
    }

    public function edit(GalleryPost $gallery)
    {
        return view('Admin.marketing.gallery.form', ['post' => $gallery, 'categories' => GalleryPost::CATEGORIES]);
    }

    public function update(Request $request, GalleryPost $gallery)
    {
        $data = $this->validated($request, ! $gallery->image);

        if ($request->hasFile('image')) {
            $data['image'] = Media::replace($gallery->image, $request->file('image'), self::FOLDER);
        }

        $gallery->update($data);

        return redirect()->route('management.gallery.index')
            ->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(GalleryPost $gallery)
    {
        Media::delete($gallery->image);
        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus dari galeri.');
    }

    public function toggleActive(GalleryPost $gallery)
    {
        $gallery->update(['is_active' => ! $gallery->is_active]);

        return back()->with('success', $gallery->is_active
            ? 'Foto ditampilkan di landing page.'
            : 'Foto disembunyikan dari landing page.');
    }

    private function validated(Request $request, bool $imageRequired): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => ['required', Rule::in(GalleryPost::CATEGORIES)],
            'taken_on' => 'nullable|date',
            'image' => ($imageRequired ? 'required|' : 'nullable|') . Media::IMAGE_RULE,
        ]);

        unset($data['image']);
        $data['is_active'] = $request->has('is_active');

        return $data;
    }
}
