@extends('layouts.admin')

@section('page-title', $category->exists ? 'Edit Kategori' : 'Tambah Kategori')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.kategori.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Kategori</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $category->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $category->exists ? route('admin.kategori.update', $category) : route('admin.kategori.store') }}"
      class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($category->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.input name="name" label="Nama Kategori" :value="$category->name" placeholder="Olahraga" required />
    <x-a.input name="slug" label="Slug (opsional)" :value="$category->slug" placeholder="olahraga" hint="Dibuat otomatis dari nama kalau dikosongkan. Dipakai sebagai filter galeri." />
    <x-a.input name="sort_order" label="Urutan Tampil" type="number" :value="$category->sort_order ?? \App\Models\Category::count() + 1" />
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.kategori.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
