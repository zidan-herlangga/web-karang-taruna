@extends('layouts.admin')

@section('page-title', 'Testimoni')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <x-a.search placeholder="Cari nama / kutipan…" class="order-last w-full sm:order-none sm:w-auto" />

  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Testimoni</h1>
    <p class="mt-1 text-sm text-neutral-500">Kutipan alumni/anggota di beranda. Yang tampil: entri pertama.</p>
  </div>
  <a href="{{ route('admin.testimoni.create') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">Tambah Testimoni</a>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2">
  @forelse ($testimonials as $testimonial)
    <article class="rounded-2xl border border-neutral-200 bg-white p-6">
      <p class="font-display text-lg leading-snug">&ldquo;{{ Str::limit($testimonial->quote, 120) }}&rdquo;</p>
      <div class="mt-4 flex items-center justify-between gap-3">
        <div>
          <p class="text-sm font-semibold">{{ $testimonial->author }}</p>
          <p class="text-xs text-neutral-400">{{ $testimonial->role }}</p>
        </div>
        <div class="flex items-center gap-3 text-xs">
          <a href="{{ route('admin.testimoni.edit', $testimonial) }}" class="font-medium underline-offset-4 hover:underline">Edit</a>
          <form action="{{ route('admin.testimoni.destroy', $testimonial) }}" method="POST" onsubmit="return confirm('Hapus testimoni ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
          </form>
        </div>
      </div>
    </article>
  @empty
    <p class="rounded-2xl border border-dashed border-neutral-300 p-10 text-center text-sm text-neutral-400 sm:col-span-2">Belum ada testimoni.</p>
  @endforelse
</div>
{{ $testimonials->links() }}
@endsection
