<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Letter;
use App\Models\Member;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LetterController extends Controller
{
    public function index()
    {
        return view('admin.letters.index', [
            'letters' => Letter::query()
                ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                    ->where('subject', 'like', "%{$term}%")
                    ->orWhere('recipient_name', 'like', "%{$term}%")
                    ->orWhere('number', 'like', "%{$term}%")))
                ->when(request('jenis'), fn ($query, $type) => $query->where('type', $type))
                ->latest('letter_date')
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.letters.form', [
            'letter' => new Letter(['letter_date' => now()->toDateString()]),
            'members' => Member::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['body'] = HtmlSanitizer::clean($data['body']);

        Letter::create($data + ['user_id' => $request->user()->id]);

        return redirect()->route('admin.surat.index')->with('success', 'Draft surat berhasil disimpan. Terbitkan untuk mendapat nomor surat.');
    }

    public function edit(Letter $letter)
    {
        return view('admin.letters.form', [
            'letter' => $letter,
            'members' => Member::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Letter $letter): RedirectResponse
    {
        $data = $this->validated($request);
        $data['body'] = HtmlSanitizer::clean($data['body']);

        if ($letter->status === 'terbit') {
            unset($data['type'], $data['letter_date']);
        }

        $letter->update($data);

        return redirect()->route('admin.surat.index')->with('success', 'Surat berhasil diperbarui.');
    }

    public function publish(Letter $letter): RedirectResponse
    {
        if ($letter->status === 'terbit') {
            return back()->with('error', 'Surat sudah diterbitkan sebelumnya.');
        }

        $letter->update(['status' => 'terbit']);
        $letter->issueNumber();

        return back()->with('success', "Surat diterbitkan dengan nomor {$letter->number}.");
    }

    public function print(Letter $letter)
    {
        return view('admin.letters.print', ['letter' => $letter]);
    }

    public function destroy(Letter $letter): RedirectResponse
    {
        $letter->delete();

        return back()->with('success', 'Surat berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:' . implode(',', array_keys(Letter::TYPES))],
            'subject' => ['required', 'string', 'max:150'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_detail' => ['nullable', 'string', 'max:300'],
            'place' => ['nullable', 'string', 'max:60'],
            'letter_date' => ['required', 'date'],
            'body' => ['required', 'string'],
            'cc' => ['nullable', 'string', 'max:300'],
            'signers' => ['nullable', 'array', 'max:2'],
            'signers.*' => ['exists:members,id'],
        ]);
    }
}
