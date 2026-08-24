<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        return view('admin.agendas.index', [
            'agendas' => Agenda::query()
                ->when(request('q'), fn ($query, $term) => $query->where(fn ($q) => $q
                    ->where('title', 'like', "%{$term}%")
                    ->orWhere('location', 'like', "%{$term}%")))
                ->orderByDesc('event_date')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.agendas.form', [
            'agenda' => new Agenda(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Agenda::create($this->validated($request));

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil ditambahkan.');
    }

    public function edit(Agenda $agenda)
    {
        return view('admin.agendas.form', [
            'agenda' => $agenda,
        ]);
    }

    public function update(Request $request, Agenda $agenda): RedirectResponse
    {
        $agenda->update($this->validated($request));

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diperbarui.');
    }

    public function destroy(Agenda $agenda): RedirectResponse
    {
        $agenda->delete();

        return back()->with('success', 'Agenda berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
            'time_text' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
