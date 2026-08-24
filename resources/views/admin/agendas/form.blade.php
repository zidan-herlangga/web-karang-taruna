@extends('layouts.admin')

@section('page-title', $agenda->exists ? 'Edit Agenda' : 'Tambah Agenda')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.agenda.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Agenda</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $agenda->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $agenda->exists ? route('admin.agenda.update', $agenda) : route('admin.agenda.store') }}"
      class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($agenda->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.input name="title" label="Nama Kegiatan" :value="$agenda->title" placeholder="Pentas Seni Malam Budaya" required />
    <x-a.input name="event_date" label="Tanggal" type="date" :value="$agenda->event_date?->format('Y-m-d')" required />
    <div class="grid gap-5 sm:grid-cols-2">
      <x-a.input name="time_text" label="Waktu (teks)" :value="$agenda->time_text" placeholder="19.00 WIB — selesai" />
      <x-a.input name="location" label="Lokasi" :value="$agenda->location" placeholder="Lapangan Desa" />
    </div>
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.agenda.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
