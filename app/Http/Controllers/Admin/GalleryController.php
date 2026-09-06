<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Gallery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        return view('admin.galleries.index', [
            'galleries' => Gallery::query()
                ->with('category')
                ->when(request('q'), fn ($query, $term) => $query->where('title', 'like', "%{$term}%"))
                ->orderBy('sort_order')
                ->paginate(12)
                ->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.galleries.form', [
            'gallery' => new Gallery(),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request, true);
        $data['image'] = $this->resolveImage($request);

        if (! $data['image']) {
            return redirect()->route('admin.galeri.create')->withInput()->with('error', 'Unggah foto atau isi URL foto.');
        }

        Gallery::create($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.form', [
            'gallery' => $gallery,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Gallery $gallery): RedirectResponse
    {
        $data = $this->validated($request, false);
        $newImage = $this->resolveImage($request);

        if (! empty($data['remove_image']) && ! $newImage) {
            return redirect()->route('admin.galeri.edit', $gallery)->withInput()->with('error', 'Unggah foto atau isi URL foto.');
        }

        if (! empty($data['remove_image']) || $newImage) {
            $this->deleteImage($gallery->image);
            $data['image'] = $newImage;
        } else {
            unset($data['image']);
        }

        unset($data['remove_image']);
        $gallery->update($data);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery): RedirectResponse
    {
        $this->deleteImage($gallery->image);
        $gallery->delete();

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }

    private function validated(Request $request, bool $creating): array
    {
        $rules = [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:1000'],
            'remove_image' => ['nullable', 'boolean'],
        ];

        $data = $request->validate($rules);
        unset($data['image_file'], $data['image_url']);

        return $data;
    }

    private function resolveImage(Request $request): ?string
    {
        if ($request->hasFile('image_file')) {
            return $request->file('image_file')->store('galleries', 'public');
        }

        return $request->input('image_url') ?: null;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
