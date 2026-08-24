@extends('layouts.admin')

@section('page-title', $testimonial->exists ? 'Edit Testimoni' : 'Tambah Testimoni')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.testimoni.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Testimoni</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $testimonial->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $testimonial->exists ? route('admin.testimoni.update', $testimonial) : route('admin.testimoni.store') }}"
      class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($testimonial->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.textarea name="quote" label="Kutipan" rows="4" :value="$testimonial->quote" required />
    <div class="grid gap-5 sm:grid-cols-2">
      <x-a.input name="author" label="Nama" :value="$testimonial->author" placeholder="Rizky Pratama" required />
      <x-a.input name="role" label="Peran" :value="$testimonial->role" placeholder="Alumni 2019 · Fotografer" required />
    </div>
    <x-a.select name="rating" label="Rating Bintang" :options="[1 => '1 bintang', 2 => '2 bintang', 3 => '3 bintang', 4 => '4 bintang', 5 => '5 bintang']" :selected="$testimonial->rating ?? 5" />
    <x-a.input name="sort_order" label="Urutan Tampil" type="number" :value="$testimonial->sort_order ?? \App\Models\Testimonial::count() + 1" hint="Entri pertama yang tampil di beranda." />
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.testimoni.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
