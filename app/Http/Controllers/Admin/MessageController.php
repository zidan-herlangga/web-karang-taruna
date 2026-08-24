<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;

class MessageController extends Controller
{
    public function index()
    {
        return view('admin.messages.index', [
            'messages' => Message::query()
                ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('message', 'like', "%{$term}%")))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function show(Message $message)
    {
        $message->markAsRead();

        return view('admin.messages.show', ['message' => $message]);
    }

    public function markRead(Message $message): RedirectResponse
    {
        $message->read_at = now();
        $message->save();

        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function destroy(Message $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Pesan berhasil dihapus.');
    }
}
