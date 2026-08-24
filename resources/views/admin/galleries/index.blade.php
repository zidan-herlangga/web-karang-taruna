@extends('layouts.admin')

@section('page-title', 'Galeri')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <x-a.search placeholder="Cari judul foto…" class="order-last w-full sm:order-none sm:w-auto" />

  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Galeri</h1>
    <p class="mt-1 text-sm text-neutral-500">Foto kegiatan di halaman Galeri.</p>
  </div>
  <a href="{{ route('admin.galeri.create') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">Tambah Foto</a>
</div>

<div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
  @forelse ($galleries as $gallery)
    <figure class="group overflow-hidden rounded-2xl border border-neutral-200 bg-white">
      <img src="{{ $gallery->image_url }}" alt="" class="aspect-[3/4] w-full object-cover grayscale transition group-hover:grayscale-0" />
      <figcaption class="space-y-1.5 p-3.5">
        <p class="truncate text-sm font-medium">{{ $gallery->title }}</p>
        <div class="flex items-center justify-between gap-2">
          <span class="rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide">{{ $gallery->category?->name ?? '—' }}</span>
          <span class="flex items-center gap-2.5 text-xs">
            <a href="{{ route('admin.galeri.edit', $gallery) }}" class="font-medium underline-offset-4 hover:underline">Edit</a>
            <form action="{{ route('admin.galeri.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Hapus foto ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
            </form>
          </span>
        </div>
      </figcaption>
    </figure>
  @empty
    <p class="rounded-2xl border border-dashed border-neutral-300 p-10 text-center text-sm text-neutral-400 sm:col-span-2 lg:col-span-4">Belum ada foto.</p>
  @endforelse
</div>
{{ $galleries->links() }}
@endsection
