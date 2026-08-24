<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function __invoke()
    {
        return view('blog', [
            'setting' => Setting::current(),
            'posts' => Post::published()
                ->with('category')
                ->latest('published_at')
                ->paginate(9),
        ]);
    }

    public function show(Post $post)
    {
        abort_unless($post->status === 'published', 404);

        $related = Post::published()
            ->when($post->category_id, fn ($query) => $query->where('category_id', $post->category_id))
            ->whereKeyNot($post)
            ->latest('published_at')
            ->limit(3)
            ->get();

        $comments = $post->comments()
            ->approved()
            ->topLevel()
            ->with(['replies' => fn ($query) => $query->approved()])
            ->oldest()
            ->get();

        return view('blog-detail', [
            'setting' => Setting::current(),
            'post' => $post->load(['category', 'author']),
            'related' => $related,
            'comments' => $comments,
            'commentCount' => $post->comments()->approved()->count(),
        ]);
    }

    public function storeComment(Request $request, Post $post): RedirectResponse
    {
        abort_unless($post->status === 'published', 404);

        if ($this->blockedAsBot($request)) {
            return redirect()
                ->to($post->slug ? url('/blog/' . $post->slug) . '#komentar' : route('blog'))
                ->with('comment_posted', true);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'body' => ['required', 'string', 'min:3', 'max:1000'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'body.required' => 'Komentar wajib diisi.',
            'body.min' => 'Komentar minimal 3 karakter.',
            'body.max' => 'Komentar maksimal 1000 karakter.',
        ]);

        $parentId = isset($data['parent_id'])
            ? Comment::query()->approved()->whereKey($data['parent_id'])->where('post_id', $post->id)->value('id')
            : null;

        Comment::create([
            'post_id' => $post->id,
            'parent_id' => $parentId,
            'name' => $data['name'],
            'body' => $data['body'],
            'status' => Comment::STATUS_PENDING,
        ]);

        return redirect()
            ->to(url("/blog/{$post->slug}") . '#komentar')
            ->with('comment_pending', true);
    }

    private function blockedAsBot(Request $request): bool
    {
        if ($request->filled('website')) {
            return true;
        }

        try {
            $openedAt = (int) decrypt((string) $request->input('opened_at'));
        } catch (\Throwable) {
            return true;
        }

        return $openedAt <= 0 || (now()->timestamp - $openedAt) < 3;
    }
}
