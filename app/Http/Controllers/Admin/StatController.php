<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class StatController extends Controller
{
    public function index()
    {
        return view('admin.statistik.index', [
            'stats' => Stat::query()
                ->when(request('q'), fn ($query, $term) => $query->where('label', 'like', "%{$term}%"))
                ->orderBy('sort_order')
                ->paginate(15)
                ->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.statistik.form', ['stat' => new Stat()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Stat::create($this->validated($request));

        return redirect()->route('admin.statistik.index')->with('success', 'Statistik berhasil ditambahkan.');
    }

    public function edit(Stat $stat)
    {
        return view('admin.statistik.form', ['stat' => $stat]);
    }

    public function update(Request $request, Stat $stat): RedirectResponse
    {
        $stat->update($this->validated($request));

        return redirect()->route('admin.statistik.index')->with('success', 'Statistik berhasil diperbarui.');
    }

    public function destroy(Stat $stat): RedirectResponse
    {
        $stat->delete();

        return back()->with('success', 'Statistik berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:255'],
            'target' => ['required', 'integer', 'min:0', 'max:1000000'],
            'suffix' => ['nullable', 'string', 'max:10'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);
    }
}
