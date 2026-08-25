@extends('layouts.app')

@section('title', 'Galeri Kegiatan | ' . $setting->site_name)
@section('description', 'Dokumentasi momen kegiatan ' . $setting->site_name . ' sepanjang tahun.')

<section class="relative overflow-hidden pb-12 pt-32 sm:pt-40">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
    <p class="reveal text-xs font-medium uppercase tracking-[0.22em] text-neutral-400">
      <a href="{{ route('home') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Beranda</a>
      <span class="mx-2">/</span>Galeri
    </p>
    <h1 class="reveal mt-5 max-w-3xl font-display text-4xl font-bold leading-[1.08] tracking-tight sm:text-6xl" data-delay="100">
      Setiap kegiatan layak <em class="font-accent font-normal italic">dikenang.</em>
    </h1>
    <p class="reveal mt-6 max-w-2xl leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
      Dokumentasi momen kegiatan kami sepanjang tahun. Arahkan kursor ke foto untuk
      melihat warnanya kembali.
    </p>
  </div>
</section>

<section class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:py-20" data-filterable>
    <div class="flex flex-wrap items-center justify-between gap-4">
      <div class="reveal flex flex-wrap gap-2" role="group" aria-label="Filter kategori galeri">
        <button type="button" class="filter-btn {{ $selectedCategory ? '' : 'is-active' }}" data-filter="all" aria-pressed="{{ $selectedCategory ? 'false' : 'true' }}">Semua</button>
        @foreach ($categories as $category)
          @php $isActive = $selectedCategory === $category->slug; @endphp
          <button type="button" class="filter-btn {{ $isActive ? 'is-active' : '' }}" data-filter="{{ $category->slug }}" aria-pressed="{{ $isActive ? 'true' : 'false' }}">{{ $category->name }}</button>
        @endforeach
      </div>
      <p class="reveal text-xs text-neutral-500 dark:text-neutral-400" data-delay="100">
        Menampilkan <span id="gallery-count" data-count class="font-semibold text-neutral-900 dark:text-white">{{ $galleries->total() }}</span> momen
      </p>
    </div>

    <div class="reveal relative mt-6 max-w-md" data-delay="150">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="pointer-events-none absolute left-4 top-1/2 size-4 -translate-y-1/2 text-neutral-400"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
      <input type="search" data-live-search placeholder="Cari judul atau kategori…"
             class="w-full rounded-full border border-neutral-300 bg-white py-2.5 pl-11 pr-4 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:bg-neutral-900 dark:focus:border-white"
             aria-label="Cari foto di galeri" />
    </div>

    <div class="mt-10 grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
      @forelse ($galleries as $index => $item)
        <figure data-search-item data-category="{{ $item->category?->slug }}"
                data-search-text="{{ $item->title }} {{ $item->category?->name }}"
                class="gallery-item reveal group relative overflow-hidden rounded-2xl border border-neutral-200 dark:border-neutral-800 {{ $selectedCategory && $selectedCategory !== $item->category?->slug ? 'hidden' : '' }}" @if ($index % 4 !== 0) data-delay="{{ ($index % 4) * 50 }}" @endif>
          <div class="media-frame aspect-[4/5] w-full">
            <span class="img-skeleton" aria-hidden="true"></span>
            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy" decoding="async" data-reveal
                 class="h-full w-full object-cover grayscale transition duration-500 group-hover:scale-105 group-hover:grayscale-0" />
          </div>
          <button type="button" data-lightbox="{{ $item->image_url }}" data-title="{{ $item->title }}" data-category="{{ $item->category?->name }}"
                  class="absolute inset-0 z-10 cursor-zoom-in" aria-label="Perbesar foto {{ $item->title }}"></button>
          <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
          <figcaption class="pointer-events-none absolute inset-x-0 bottom-0 p-4">
            <p class="text-sm font-semibold text-white">{{ Str::limit($item->title, 30) }}</p>
            <p class="text-xs text-white/70">{{ $item->category?->name }}</p>
          </figcaption>
        </figure>
      @empty
        <p class="col-span-full rounded-3xl border border-dashed border-neutral-300 p-10 text-center text-sm text-neutral-500 dark:border-neutral-700 dark:text-neutral-400">
          Belum ada foto di galeri.
        </p>
      @endforelse

      @if ($galleries->hasPages())
        <div class="col-span-full mt-8">
          {{ $galleries->links() }}
        </div>
      @endif

      <div data-empty-state class="col-span-full hidden rounded-3xl border border-dashed border-neutral-300 p-10 text-center dark:border-neutral-700">
        <p class="text-sm text-neutral-500 dark:text-neutral-400">
          Tidak ada foto yang cocok<span class="hidden sm:inline"> dengan "<span data-empty-query class="font-semibold text-neutral-900 dark:text-white"></span>"</span>. Coba kata kunci lain.
        </p>
        <button type="button" data-reset-search class="mt-4 rounded-full border border-neutral-300 px-5 py-2 text-xs font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">Hapus pencarian</button>
      </div>
    </div>
  </div>
</section>

<section class="mx-auto max-w-6xl px-4 pb-24 sm:px-6">
  <div class="reveal relative overflow-hidden rounded-[2.5rem] bg-neutral-900 px-6 py-14 text-center text-white sm:px-16 dark:bg-white dark:text-neutral-900">
    <div class="bg-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
    <div class="relative">
      <h2 class="mx-auto max-w-xl font-display text-2xl font-bold tracking-tight sm:text-3xl">
        Inilah wajah kampung yang mau bergerak.
      </h2>
      <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed opacity-60">
        Mau wajahmu muncul di galeri berikutnya? Daftarkan dirimu sebagai anggota.
      </p>
      <a href="{{ route('gabung') }}#form-gabung" class="mt-7 inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-neutral-900 transition hover:bg-neutral-200 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-800">
        Gabung Sekarang
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
      </a>
    </div>
  </div>
</section>

<div id="lightbox" class="lightbox fixed inset-0 z-[70] hidden bg-neutral-950/95 p-4 backdrop-blur-sm sm:p-10" role="dialog" aria-modal="true" aria-label="Pratinjau foto galeri">
  <button id="lightbox-close" type="button" aria-label="Tutup pratinjau"
          class="absolute right-4 top-4 grid size-11 place-items-center rounded-full border border-white/20 text-white/80 transition hover:border-white hover:text-white">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
  </button>
  <button id="lightbox-prev" type="button" aria-label="Foto sebelumnya"
          class="absolute left-3 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-white/20 text-white/80 transition hover:border-white hover:text-white sm:left-6">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
  </button>
  <button id="lightbox-next" type="button" aria-label="Foto berikutnya"
          class="absolute right-3 top-1/2 grid size-11 -translate-y-1/2 place-items-center rounded-full border border-white/20 text-white/80 transition hover:border-white hover:text-white sm:right-6">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
  </button>

  <figure class="mx-auto flex h-full max-w-4xl flex-col items-center justify-center gap-5">
    <img id="lightbox-img" src="" alt="" class="lightbox-img max-h-[78vh] max-w-full rounded-2xl object-contain shadow-2xl shadow-black/60" />
    <figcaption class="text-center">
      <p id="lightbox-title" class="font-display text-lg font-semibold text-white"></p>
      <p id="lightbox-category" class="mt-1 text-xs uppercase tracking-[0.2em] text-white/50"></p>
    </figcaption>
  </figure>
</div>
