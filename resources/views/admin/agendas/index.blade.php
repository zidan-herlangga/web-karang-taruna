@extends('layouts.admin')

@section('page-title', 'Agenda')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <x-a.search placeholder="Cari kegiatan / lokasi�" class="order-last w-full sm:order-none sm:w-auto" />

  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Agenda</h1>
    <p class="mt-1 text-sm text-neutral-500">Kegiatan mendatang yang tampil di halaman Program.</p>
  </div>
  <a href="{{ route('admin.agenda.create') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">Tambah Agenda</a>
</div>

<div class="mt-6 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-neutral-200 text-xs uppercase tracking-wider text-neutral-400">
      <tr>
        <th class="px-5 py-3.5 font-semibold">Kegiatan</th>
        <th class="px-5 py-3.5 font-semibold">Tanggal</th>
        <th class="px-5 py-3.5 font-semibold">Waktu</th>
        <th class="px-5 py-3.5 font-semibold">Lokasi</th>
        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-neutral-100">
      @forelse ($agendas as $agenda)
        <tr class="transition hover:bg-neutral-50">
          <td class="max-w-xs px-5 py-3.5 font-medium">{{ Str::limit($agenda->title, 50) }}</td>
          <td class="px-5 py-3.5 tabular">{{ $agenda->event_date->locale('id')->translatedFormat('d M Y') }} @if ($agenda->event_date->isPast()) <span class="ml-1 rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] uppercase text-neutral-400">lewat</span> @endif</td>
          <td class="px-5 py-3.5">{{ $agenda->time_text ?: '—' }}</td>
          <td class="px-5 py-3.5">{{ $agenda->location ?: '—' }}</td>
          <td class="px-5 py-3.5">
            <div class="flex items-center justify-end gap-3">
              <a href="{{ route('admin.agenda.edit', $agenda) }}" class="font-medium underline-offset-4 hover:underline">Edit</a>
              <form action="{{ route('admin.agenda.destroy', $agenda) }}" method="POST" onsubmit="return confirm('Hapus agenda ini?')">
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

{{ $agendas->links() }}
</div>
@endsection
