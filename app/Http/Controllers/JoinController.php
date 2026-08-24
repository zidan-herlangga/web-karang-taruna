<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MemberApplication;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class JoinController extends Controller
{
    public function index()
    {
        return view('gabung', [
            'setting' => Setting::current(),
            'categories' => Category::orderBy('sort_order')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if ($this->blockedAsBot($request)) {
            return back()->with('success', 'Pendaftaran terkirim! Pengurus akan menghubungi WhatsApp kamu untuk langkah selanjutnya.');
        }

        $data = $request->validate([
            'nama' => ['required', 'string', 'min:3', 'max:255'],
            'sekolah' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'telepon' => ['required', 'string', 'min:8', 'max:30'],
            'pesan' => ['nullable', 'string', 'min:10', 'max:1000'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.min' => 'Nama minimal 3 karakter.',
            'telepon.required' => 'Nomor WhatsApp wajib diisi.',
            'telepon.min' => 'Nomor WhatsApp minimal 8 karakter.',
            'pesan.min' => 'Ceritakan sedikit tentang dirimu (minimal 10 karakter).',
        ]);

        MemberApplication::create([
            'name' => $data['nama'],
            'school' => $data['sekolah'] ?? null,
            'category_id' => $data['category_id'] ?? null,
            'phone' => $data['telepon'],
            'motivation' => $data['pesan'] ?? null,
        ]);

        return back()->with('success', 'Pendaftaran terkirim! Pengurus akan menghubungi WhatsApp kamu untuk langkah selanjutnya.');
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
