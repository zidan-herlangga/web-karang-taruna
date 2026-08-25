@extends('layouts.admin')

@section('page-title', $program->exists ? 'Edit Program' : 'Tambah Program')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.program.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Program</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $program->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $program->exists ? route('admin.program.update', $program) : route('admin.program.store') }}"
      enctype="multipart/form-data" class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($program->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.select name="category_id" label="Kategori / Divisi" :options="$categories->pluck('name', 'id')->all()" :selected="$program->category_id" required />

    <x-a.input name="title" label="Nama Program" :value="$program->title" placeholder="Tunas Cup" required />
    <x-a.textarea name="description" label="Deskripsi Singkat" rows="3" :value="$program->description" hint="1–2 kalimat, tampil di kartu program." />

    @if ($program->exists && $program->image)
      <div>
        <p class="mb-2 text-sm font-medium">Foto Saat Ini</p>
        <img src="{{ $program->image_url }}" alt="" class="h-32 w-56 rounded-xl object-cover" />
        <label class="mt-2 flex items-center gap-2 text-sm">
          <input type="checkbox" name="remove_image" value="1" class="accent-neutral-900" /> Hapus foto
        </label>
      </div>
    @endif

    <div>
      <label for="image_file" class="mb-1.5 block text-sm font-medium">{{ $program->exists ? 'Ganti Foto (opsional)' : 'Unggah Foto' }}</label>
      <input type="file" id="image_file" name="image_file" accept="image/*"
             class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-neutral-900 file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white" />
      @error('image_file')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
      <p class="mt-1 text-xs text-neutral-400">JPG/PNG/WebP maks 4 MB. Atau isi URL di bawah.</p>
    </div>

    <x-a.input name="image_url" label="URL Foto (opsional)" :value="old('image_url')" placeholder="https://…" hint="Dipakai jika tidak mengunggah file." />
    <x-a.input name="schedule_text" label="Jadwal (teks)" :value="$program->schedule_text" placeholder="Latihan: Rabu & Jumat, 16.00 WIB" />

    <label class="flex items-center gap-3 rounded-xl border border-neutral-300 px-4 py-3 text-sm">
      <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $program->is_featured)) class="size-4 accent-neutral-900" />
      Tandai sebagai unggulan
    </label>

    <x-a.input name="sort_order" label="Urutan Tampil" type="number" :value="$program->sort_order ?? \App\Models\Program::count() + 1" />
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.program.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
