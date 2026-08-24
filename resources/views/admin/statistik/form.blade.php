@extends('layouts.admin')

@section('page-title', $stat->exists ? 'Edit Statistik' : 'Tambah Statistik')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.statistik.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Statistik</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $stat->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $stat->exists ? route('admin.statistik.update', $stat) : route('admin.statistik.store') }}"
      class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($stat->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.input name="label" label="Label" :value="$stat->label" placeholder="Anggota Aktif" required />
    <x-a.input name="target" label="Target Angka" type="number" :value="$stat->target" required hint="Angka akhir yang dihitung animasi counter." />
    <x-a.input name="suffix" label="Sufiks (opsional)" :value="$stat->suffix" placeholder="+" hint="Contoh: + untuk 120+, % untuk persen." />
    <x-a.input name="sort_order" label="Urutan Tampil" type="number" :value="$stat->sort_order ?? \App\Models\Stat::count() + 1" />
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.statistik.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
