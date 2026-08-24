@extends('layouts.admin')

@section('page-title', 'Artikel Blog')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <x-a.search placeholder="Cari judul artikel…" class="order-last w-full sm:order-none sm:w-auto" />

  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Artikel Blog</h1>
    <p class="mt-1 text-sm text-neutral-500">Tulisan &amp; kabar yang tampil di halaman Blog.</p>
  </div>
  <a href="{{ route('admin.artikel.create') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">Tulis Artikel</a>
</div>

<div class="mt-6 grid gap-4 sm:grid-cols-2">
  @forelse ($posts as $post)
    <article class="overflow-hidden rounded-2xl border border-neutral-200 bg-white transition hover:border-neutral-900">
      <div class="flex gap-4 p-4">
        @if ($post->image)
          <img src="{{ $post->image_url }}" alt="" class="size-20 shrink-0 rounded-xl object-cover grayscale" />
        @endif
        <div class="min-w-0 flex-1">
          <div class="flex items-start justify-between gap-2">
            <h2 class="truncate font-display text-base font-semibold">{{ $post->title }}</h2>
            <span class="shrink-0 rounded-full px-2.5 py-1 text-[10px] font-semibold uppercase tracking-wide {{ $post->status === 'published' ? 'bg-emerald-100 text-emerald-800' : 'bg-neutral-100 text-neutral-500' }}">
              {{ $post->status === 'published' ? 'Terbit' : 'Draft' }}
            </span>
          </div>
          <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-neutral-500">{{ $post->excerpt ?: Str::limit(strip_tags($post->content), 110) }}</p>
          <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px] text-neutral-400">
            @if ($post->category)
              <span>{{ $post->category->name }}</span><span>&bull;</span>
            @endif
            <span>{{ $post->published_at?->locale('id')->translatedFormat('d M Y, H.i') ?? 'Belum terjadwal' }}</span>
          </div>
          <div class="mt-2 flex items-center gap-3 text-xs">
            @if ($post->status === 'published')
              <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="font-medium underline-offset-4 hover:underline">Lihat</a>
            @endif
            <a href="{{ route('admin.artikel.edit', $post) }}" class="font-medium underline-offset-4 hover:underline">Edit</a>
            <form action="{{ route('admin.artikel.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus artikel ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
            </form>
          </div>
        </div>
      </div>
    </article>
  @empty
    <p class="rounded-2xl border border-dashed border-neutral-300 p-10 text-center text-sm text-neutral-400 sm:col-span-2">Belum ada artikel.</p>
  @endforelse
</div>
{{ $posts->links() }}
@endsection
