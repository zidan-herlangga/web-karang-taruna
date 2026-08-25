@extends('layouts.admin')

@section('page-title', 'Statistik')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <x-a.search placeholder="Cari label statistik…" class="order-last w-full sm:order-none sm:w-auto" />

  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Statistik</h1>
    <p class="mt-1 text-sm text-neutral-500">Angka animasi di beranda: anggota aktif, kegiatan, dll.</p>
  </div>
  <a href="{{ route('admin.statistik.create') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">Tambah Statistik</a>
</div>

<div class="mt-6 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-neutral-200 text-xs uppercase tracking-wider text-neutral-400">
      <tr>
        <th class="px-5 py-3.5 font-semibold">Label</th>
        <th class="px-5 py-3.5 font-semibold">Target</th>
        <th class="px-5 py-3.5 font-semibold">Sufiks</th>
        <th class="px-5 py-3.5 font-semibold">Urutan</th>
        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-neutral-100">
      @forelse ($stats as $stat)
        <tr class="transition hover:bg-neutral-50">
          <td class="px-5 py-3.5 font-medium">{{ $stat->label }}</td>
          <td class="px-5 py-3.5 tabular">{{ $stat->target }}</td>
          <td class="px-5 py-3.5">{{ $stat->suffix ?: '—' }}</td>
          <td class="px-5 py-3.5 tabular">{{ $stat->sort_order }}</td>
          <td class="px-5 py-3.5">
            <div class="flex items-center justify-end gap-3">
              <a href="{{ route('admin.statistik.edit', $stat) }}" class="font-medium underline-offset-4 hover:underline">Edit</a>
              <form action="{{ route('admin.statistik.destroy', $stat) }}" method="POST" onsubmit="return confirm('Hapus statistik ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-5 py-10 text-center text-neutral-400">Belum ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $stats->links() }}
@endsection
