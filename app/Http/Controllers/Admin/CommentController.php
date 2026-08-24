<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        return view('admin.comments.index', [
            'comments' => Comment::query()
                ->with(['post:id,slug,title', 'parent:id'])
                ->when(request('status'), fn ($query, $status) => $query->where('status', $status))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'pendingCount' => Comment::query()->where('status', Comment::STATUS_PENDING)->count(),
        ]);
    }

    public function approve(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => Comment::STATUS_APPROVED]);

        return back()->with('success', 'Komentar disetujui dan tampil di artikel.');
    }

    public function hide(Comment $comment): RedirectResponse
    {
        $comment->update(['status' => Comment::STATUS_PENDING]);

        return back()->with('success', 'Komentar disembunyikan dari artikel.');
    }

    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Komentar berhasil dihapus.');
    }
}
