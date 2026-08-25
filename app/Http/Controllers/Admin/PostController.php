<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\HtmlSanitizer;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;

class PostController extends Controller
{
    public function index()
    {
        return view('admin.posts.index', [
            'posts' => Post::query()
                ->with('category')
                ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                    ->where('title', 'like', "%{$term}%")
                    ->orWhere('content', 'like', "%{$term}%")))
                ->latest()
                ->paginate(12)
                ->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.posts.form', [
            'post' => new Post(),
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['content'] = HtmlSanitizer::clean($data['content']);
        $data['image'] = $this->storeImage($request);
        $data['user_id'] = $request->user()->id;
        $data['published_at'] = $this->resolvePublishedAt($data);

        Post::create($data + ['slug' => Str::slug($data['title'])]);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Post $post)
    {
        return view('admin.posts.form', [
            'post' => $post,
            'categories' => Category::orderBy('sort_order')->get(),
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $this->validated($request, $post->id);
        $data['content'] = HtmlSanitizer::clean($data['content']);

        if (! empty($data['remove_image'])) {
            $this->deleteImage($post->image);
            $data['image'] = null;
        } elseif ($request->hasFile('image_file')) {
            $this->deleteImage($post->image);
            $data['image'] = $this->storeImage($request);
        }

        unset($data['remove_image']);

        if (array_key_exists('published_at', $data)) {
            $data['published_at'] = $this->resolvePublishedAt($data, $post);
        } else {
            unset($data['published_at']);
        }

        $post->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->deleteImage($post->image);
        $post->delete();

        return back()->with('success', 'Artikel berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:posts,slug,' . ($ignoreId ?? 'NULL')],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,avif', 'max:4096'],
            'image_url' => ['nullable', 'url', 'max:1000'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $data['category_id'] = $data['category_id'] ?? null;
        unset($data['image_file'], $data['image_url']);

        return $data;
    }

    private function resolvePublishedAt(array $data, ?Post $post = null): ?string
    {
        if (($data['status'] ?? '') !== 'published') {
            return null;
        }

        if (! empty($data['published_at'])) {
            return Carbon::parse($data['published_at'])->format('Y-m-d H:i:s');
        }

        return $post?->published_at?->format('Y-m-d H:i:s') ?? now()->format('Y-m-d H:i:s');
    }

    private function storeImage(Request $request): ?string
    {
        if ($request->hasFile('image_file')) {
            return $request->file('image_file')->store('posts', 'public');
        }

        return $request->validated('image_url') ?: null;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
