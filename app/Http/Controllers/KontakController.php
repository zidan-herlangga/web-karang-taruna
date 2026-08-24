<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Message;
use App\Models\Setting;
use Illuminate\Http\Request;

class KontakController extends Controller
{
    public function index()
    {
        return view('kontak', [
            'setting' => Setting::current(),
            'faqs' => Faq::orderBy('sort_order')->get(),
        ]);
    }

    public function store(Request $request)
    {
        if ($this->blockedAsBot($request)) {
            return back()->with('success', 'Pesan terkirim! Pengurus kami akan membalas lewat email atau WhatsApp dalam 1–2 hari kerja.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'telepon' => ['nullable', 'string', 'max:30'],
            'topik' => ['nullable', 'string', 'in:gabung,kerjasama,media,lainnya'],
            'pesan' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.min' => 'Nama minimal 3 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'pesan.required' => 'Pesan wajib diisi.',
            'pesan.min' => 'Pesan minimal 10 karakter.',
        ]);

        Message::create([
            'name' => $validated['nama'],
            'email' => $validated['email'],
            'phone' => $validated['telepon'] ?? null,
            'topic' => $validated['topik'] ?? null,
            'message' => $validated['pesan'],
        ]);

        return back()->with('success', 'Pesan terkirim! Pengurus kami akan membalas lewat email atau WhatsApp dalam 1–2 hari kerja.');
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
