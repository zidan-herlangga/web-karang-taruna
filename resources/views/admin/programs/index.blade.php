@extends('layouts.admin')

@section('page-title', 'Program')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <x-a.search placeholder="Cari nama program…" class="order-last w-full sm:order-none sm:w-auto" />

  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Program</h1>
    <p class="mt-1 text-sm text-neutral-500">Kegiatan rutin yang tampil di beranda &amp; halaman Program.</p>
  </div>
  <a href="{{ route('admin.program.create') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">Tambah Program</a>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2">
  @forelse ($programs as $program)
    <article class="overflow-hidden rounded-2xl border border-neutral-200 bg-white transition hover:border-neutral-900">
      <div class="flex gap-4 p-4">
        <img src="{{ $program->image_url }}" alt="" class="size-20 shrink-0 rounded-xl object-cover grayscale" />
        <div class="min-w-0 flex-1">
          <div class="flex items-start justify-between gap-2">
            <h2 class="truncate font-display text-base font-semibold">{{ $program->title }}</h2>
            <span class="shrink-0 rounded-full bg-neutral-100 px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide">{{ $program->category?->name ?? '—' }}</span>
          </div>
          <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-neutral-500">{{ $program->description }}</p>
          @if ($program->is_featured)
            <span class="mt-1.5 inline-block rounded-full border border-neutral-300 px-2 py-0.5 text-[10px] font-bold uppercase">Unggulan</span>
          @endif
          <div class="mt-2 flex items-center gap-3 text-xs">
            <a href="{{ route('admin.program.edit', $program) }}" class="font-medium underline-offset-4 hover:underline">Edit</a>
            <form action="{{ route('admin.program.destroy', $program) }}" method="POST" onsubmit="return confirm('Hapus program ini beserta fotonya?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
            </form>
          </div>
        </div>
      </div>
    </article>
  @empty
    <p class="rounded-2xl border border-dashed border-neutral-300 p-10 text-center text-sm text-neutral-400 sm:col-span-2">Belum ada program.</p>
  @endforelse
</div>
{{ $programs->links() }}
@endsection
