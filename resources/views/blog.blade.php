@extends('layouts.app')

@section('title', 'Blog | ' . $setting->site_name)
@section('description', 'Cerita, catatan kegiatan, dan kabar terbaru dari ' . $setting->site_name . ' — ditulis langsung oleh anggota.')

<section class="relative overflow-hidden pb-14 pt-32 sm:pt-40">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
    <p class="reveal text-xs font-medium uppercase tracking-[0.22em] text-neutral-400">
      <a href="{{ route('home') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Beranda</a>
      <span class="mx-2">/</span>Blog
    </p>
    <h1 class="reveal mt-5 max-w-3xl font-display text-4xl font-bold leading-[1.08] tracking-tight sm:text-6xl" data-delay="100">
      Cerita dari <em class="font-accent font-normal italic">lapangan.</em>
    </h1>
    <p class="reveal mt-6 max-w-2xl leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
      Catatan kegiatan, refleksi anggota, dan kabar terbaru karang taruna —
      ditulis langsung oleh yang menjalankannya.
    </p>
  </div>
</section>

<section class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24" data-filterable>
    <div class="reveal relative max-w-md">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-neutral-400"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
      <input type="search" data-live-search placeholder="Cari judul, kategori, atau isi cerita…"
             class="w-full rounded-full border border-neutral-300 bg-white py-2.5 pl-11 pr-4 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:focus:border-white"
             aria-label="Cari artikel" />
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      @forelse ($posts as $index => $post)
        @php $date = $post->published_at?->locale('id'); @endphp
        <a href="{{ route('blog.show', $post->slug) }}" data-search-item
           data-search-text="{{ $post->title }} {{ $post->excerpt }} {{ $post->category?->name }} {{ Str::limit(strip_tags($post->content), 200) }}"
           class="reveal group flex flex-col overflow-hidden rounded-3xl border border-neutral-200 transition duration-300 hover:-translate-y-1.5 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500" @if ($index % 3 !== 0) data-delay="{{ ($index % 3) * 100 }}" @endif>
          <div class="media-frame aspect-video w-full">
            <span class="img-skeleton" aria-hidden="true"></span>
            <img src="{{ $post->image_url }}" alt="{{ $post->title }}" loading="lazy" decoding="async" data-reveal
                 class="h-full w-full object-cover grayscale transition duration-500 group-hover:scale-105 group-hover:grayscale-0" />
          </div>
          <div class="flex flex-1 flex-col p-6">
            <div class="flex items-center gap-3 text-[11px] font-medium uppercase tracking-wider text-neutral-400">
              @if ($post->category)
                <span>{{ $post->category->name }}</span>
                <span aria-hidden="true">&bull;</span>
              @endif
              <time datetime="{{ $post->published_at->toDateString() }}">{{ $date->translatedFormat('d M Y') }}</time>
            </div>
            <h2 class="mt-3 font-display text-lg font-semibold leading-snug">{{ $post->title }}</h2>
            <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">
              {{ $post->excerpt ?: Str::limit(strip_tags($post->content), 140) }}
            </p>
            <span class="mt-auto inline-flex items-center gap-1.5 pt-4 text-xs font-semibold text-neutral-900 dark:text-white">
              Baca selengkapnya
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5 transition-transform group-hover:translate-x-1"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
            </span>
          </div>
        </a>
      @empty
        <p class="col-span-full rounded-3xl border border-dashed border-neutral-300 p-10 text-center text-sm text-neutral-500 dark:border-neutral-700 dark:text-neutral-400">
          Belum ada artikel. Nantikan tulisan dari anggota kami.
        </p>
      @endforelse

      <div data-empty-state class="col-span-full hidden rounded-3xl border border-dashed border-neutral-300 p-10 text-center dark:border-neutral-700">
        <p class="text-sm text-neutral-500 dark:text-neutral-400">
          Tidak ada artikel yang cocok<span class="hidden sm:inline"> dengan "<span data-empty-query class="font-semibold text-neutral-900 dark:text-white"></span>"</span>. Coba kata kunci lain.
        </p>
        <button type="button" data-reset-search class="mt-4 rounded-full border border-neutral-300 px-5 py-2 text-xs font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">Hapus pencarian</button>
      </div>
    </div>

    @if ($posts->hasPages())
      <nav class="mt-14 flex items-center justify-center gap-1.5" aria-label="Navigasi halaman">
        @if ($posts->onFirstPage())
          <span class="grid size-10 place-items-center rounded-full border border-neutral-200 text-xs text-neutral-300 dark:border-neutral-800 dark:text-neutral-600">&larr;</span>
        @else
          <a href="{{ $posts->previousPageUrl() }}" rel="prev" class="grid size-10 place-items-center rounded-full border border-neutral-300 text-xs transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">&larr;</a>
        @endif

        @foreach ($posts->getUrlRange(max(1, $posts->currentPage() - 2), min($posts->lastPage(), $posts->currentPage() + 2)) as $page => $url)
          <a href="{{ $url }}" aria-current="{{ $page === $posts->currentPage() ? 'page' : null }}"
             class="grid size-10 place-items-center rounded-full text-sm font-semibold transition {{ $page === $posts->currentPage() ? 'bg-neutral-900 text-white dark:bg-white dark:text-neutral-900' : 'border border-neutral-300 hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white' }}">{{ $page }}</a>
        @endforeach

        @if ($posts->hasMorePages())
          <a href="{{ $posts->nextPageUrl() }}" rel="next" class="grid size-10 place-items-center rounded-full border border-neutral-300 text-xs transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">&rarr;</a>
        @else
          <span class="grid size-10 place-items-center rounded-full border border-neutral-200 text-xs text-neutral-300 dark:border-neutral-800 dark:text-neutral-600">&rarr;</span>
        @endif
      </nav>
    @endif
  </div>
</section>

<section class="mx-auto max-w-6xl px-4 pb-24 sm:px-6">
  <div class="reveal relative overflow-hidden rounded-[2.5rem] bg-neutral-900 px-6 py-16 text-center text-white sm:px-16 sm:py-20 dark:bg-white dark:text-neutral-900">
    <div class="bg-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
    <div class="relative">
      <h2 class="mx-auto max-w-xl font-display text-3xl font-bold tracking-tight sm:text-4xl">
        Punya cerita yang ingin dibagikan?
      </h2>
      <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed opacity-60">
        Tulisan anggota tentang kegiatan, pengalaman, atau idemu — kirimkan, kami bantu sunting dan terbitkan.
      </p>
      <a href="{{ route('kontak') }}#form-kontak" class="mt-8 inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-neutral-900 transition hover:bg-neutral-200 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-800">
        Kirim Tulisanmu
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/></svg>
      </a>
    </div>
  </div>
</section>
