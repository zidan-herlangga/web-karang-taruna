@extends('layouts.admin')

@section('page-title', $post->exists ? 'Edit Artikel' : 'Tulis Artikel')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.artikel.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Artikel Blog</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $post->exists ? 'Edit' : 'Tulis' }}</span>
</div>

<form method="POST" action="{{ $post->exists ? route('admin.artikel.update', $post) : route('admin.artikel.store') }}"
      enctype="multipart/form-data" class="max-w rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($post->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.input name="title" label="Judul Artikel" :value="$post->title" placeholder="Suasana Malam Budaya 2026" required />

    <x-a.select name="category_id" label="Kategori (opsional)" :options="['' => '— Tanpa kategori —'] + $categories->pluck('name', 'id')->all()" :selected="$post->category_id" />

    <x-a.textarea name="excerpt" label="Ringkasan (opsional)" rows="2" :value="$post->excerpt" hint="1–2 kalimat, tampil di kartu artikel." />

    <div>
      <label for="content" class="mb-1.5 block text-sm font-medium">Isi Artikel <span class="text-red-500">*</span></label>
      <textarea id="content" name="content" rows="12" class="richtext w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-neutral-900 {{ ($errors->has('content')) ? 'border-red-400' : '' }}"
                placeholder="Tulis isi artikel di sini…">{{ old('content', $post->content) }}</textarea>
      @error('content')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
    </div>

    @if ($post->exists && $post->image)
      <div>
        <p class="mb-2 text-sm font-medium">Foto Saat Ini</p>
        <img src="{{ $post->image_url }}" alt="" class="h-32 w-56 rounded-xl object-cover" />
        <label class="mt-2 flex items-center gap-2 text-sm">
          <input type="checkbox" name="remove_image" value="1" class="accent-neutral-900" /> Hapus foto
        </label>
      </div>
    @endif

    <div>
      <label for="image_file" class="mb-1.5 block text-sm font-medium">{{ $post->exists ? 'Ganti Foto Sampul (opsional)' : 'Foto Sampul' }}</label>
      <input type="file" id="image_file" name="image_file" accept="image/*"
             class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-neutral-900 file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white" />
      @error('image_file')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
      <p class="mt-1 text-xs text-neutral-400">JPG/PNG/WebP maks 4 MB. Atau isi URL di bawah.</p>
    </div>

    <x-a.input name="image_url" label="URL Foto (opsional)" :value="old('image_url')" placeholder="https://…" hint="Dipakai jika tidak mengunggah file." />

    <div class="grid gap-5 sm:grid-cols-2">
      <x-a.select name="status" label="Status" :options="['draft' => 'Draft', 'published' => 'Terbitkan']" :selected="old('status', $post->status ?? 'draft')" />
      <x-a.input name="published_at" label="Tanggal Terbit (opsional)" type="datetime-local"
                 :value="$post->published_at?->format('Y-m-d\TH:i')" hint="Kosongkan untuk terbit sekarang." />
    </div>
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.artikel.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
