@extends('layouts.admin')

@php
    $jenisOptions = ['' => 'Semua jenis'] + collect(\App\Models\Letter::TYPES)->mapWithKeys(fn ($item, $key) => [$key => $item['label']])->all();
@endphp

@section('page-title', 'Arsip Surat')

@section('content')
<div class="mb-6 flex flex-wrap items-center justify-between gap-4">
  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Arsip Surat</h1>
    <p class="mt-1 text-sm text-neutral-500">Buat, nomori, dan cetak surat resmi organisasi.</p>
  </div>
  <a href="{{ route('admin.surat.create') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">+ Tulis Surat</a>
</div>

<div class="mb-4 flex flex-wrap items-center gap-3">
  <form method="GET" action="{{ route('admin.surat.index') }}" class="flex items-center gap-3">
    @if (request('jenis'))
      <input type="hidden" name="jenis" value="{{ request('jenis') }}" />
    @endif
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nomor, perihal, tujuan…"
           class="w-64 rounded-full border border-neutral-300 bg-white px-4 py-2 text-sm outline-none transition focus:border-neutral-900" />
  </form>
  <select onchange="window.location = this.value" class="rounded-full border border-neutral-300 bg-white px-4 py-2 text-sm outline-none transition focus:border-neutral-900">
    @foreach ($jenisOptions as $value => $label)
      <option value="{{ route('admin.surat.index', array_filter(['q' => request('q'), 'jenis' => $value])) }}" @selected(request('jenis') == $value)>{{ $label }}</option>
    @endforeach
  </select>
</div>

<div class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
  <div class="overflow-x-auto">
    <table class="w-full min-w-[720px] text-left text-sm">
      <thead>
        <tr class="border-b border-neutral-200 text-[11px] uppercase tracking-wider text-neutral-400">
          <th class="px-5 py-3.5 font-semibold">Nomor &amp; Jenis</th>
          <th class="px-5 py-3.5 font-semibold">Perihal</th>
          <th class="px-5 py-3.5 font-semibold">Tujuan</th>
          <th class="px-5 py-3.5 font-semibold">Tanggal</th>
          <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($letters as $letter)
          <tr class="border-b border-neutral-100 last:border-0 align-top">
            <td class="px-5 py-4">
              <p class="font-mono text-xs font-medium">{{ $letter->number ?? '— belum bernomor —' }}</p>
              <p class="mt-1 text-xs text-neutral-400">{{ $letter->label }}</p>
            </td>
            <td class="max-w-[240px] px-5 py-4">
              <p class="font-medium">{{ $letter->subject }}</p>
              <span class="mt-1 inline-block rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide {{ $letter->status === 'terbit' ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-100 text-neutral-500' }}">
                {{ $letter->status === 'terbit' ? 'Terbit' : 'Draft' }}
              </span>
            </td>
            <td class="max-w-[180px] px-5 py-4 text-neutral-600">{{ $letter->recipient_name }}</td>
            <td class="whitespace-nowrap px-5 py-4 text-neutral-600">{{ $letter->letter_date->locale('id')->translatedFormat('d M Y') }}</td>
            <td class="px-5 py-4">
              <div class="flex justify-end gap-3 text-xs whitespace-nowrap">
                <a href="{{ route('admin.surat.print', $letter) }}" target="_blank" class="font-medium underline-offset-4 hover:underline">Cetak</a>
                <a href="{{ route('admin.surat.pdf', $letter) }}" class="font-medium underline-offset-4 hover:underline">PDF</a>
                @if ($letter->status === 'draft')
                  <form action="{{ route('admin.surat.publish', $letter) }}" method="POST" onsubmit="return confirm('Terbitkan surat ini? Nomor akan dikunci.')">
                    @csrf
                    <button type="submit" class="font-medium text-emerald-700 underline-offset-4 hover:underline">Terbitkan</button>
                  </form>
                @endif
                <a href="{{ route('admin.surat.edit', $letter) }}" class="font-medium underline-offset-4 hover:underline">Edit</a>
                <form action="{{ route('admin.surat.destroy', $letter) }}" method="POST" onsubmit="return confirm('Hapus surat ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="font-medium text-red-600 underline-offset-4 hover:underline">Hapus</button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-neutral-400">Belum ada surat.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

{{ $letters->links() }}
@endsection
