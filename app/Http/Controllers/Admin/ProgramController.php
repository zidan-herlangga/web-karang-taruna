<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    public function index()
    {
        return view('admin.programs.index', [
            'programs' => Program::query()
                ->with('category')
                ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                    ->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")))
                ->orderBy('sort_order')
                ->paginate(12)
                ->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.programs.form', [
            'program' => new Program(),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['image'] = $this->storeImage($request);

        Program::create($data + ['slug' => Str::slug($data['title'])]);

        return redirect()->route('admin.program.index')->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program)
    {
        return view('admin.programs.form', [
            'program' => $program,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $data = $this->validated($request, $program->id);

        if (! empty($data['remove_image'])) {
            $this->deleteImage($program->image);
            $data['image'] = null;
        } elseif ($newImage = $this->resolveImage($request)) {
            $this->deleteImage($program->image);
            $data['image'] = $newImage;
        } else {
            unset($data['image']);
        }

        unset($data['remove_image']);
        $program->update($data);

        return redirect()->route('admin.program.index')->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->deleteImage($program->image);
        $program->delete();

        return back()->with('success', 'Program berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:programs,slug,' . ($ignoreId ?? 'NULL')],
            'description' => ['nullable', 'string', 'max:2000'],
            'schedule_text' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:1000'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['image_file'], $data['image_url']);

        return $data;
    }

    private function resolveImage(Request $request): ?string
    {
        if ($request->hasFile('image_file')) {
            return $request->file('image_file')->store('programs', 'public');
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
