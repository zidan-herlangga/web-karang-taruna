@php
    $megaProgramCategories = $navCategories;
    $isActiveClass = fn (string $prefix) => request()->routeIs($prefix) ? 'nav-active' : '';

    $siteName = $settings->site_name ?? 'Unit Kerja Karang Taruna 01';
    $parts = explode(' ', $siteName);
    $lastWord = array_pop($parts);
    $mainTitle = implode(' ', $parts);
@endphp

<header id="site-header" class="fixed inset-x-0 top-0 z-50">
  <div class="header-shell bg-white/80 backdrop-blur-md transition-shadow duration-300 dark:bg-neutral-950/80">
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6" aria-label="Navigasi utama">
      <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5">
        {{-- <span class="grid size-9 place-items-center rounded-xl bg-neutral-900 font-display text-sm font-bold text-white dark:bg-white dark:text-neutral-900">UKKT 01</span> --}}
        <img src="{{ asset("Picture1.png") }}" alt="Logo UKKT 01" class="h-9 w-9 ">
        <span class="font-display text-lg font-bold tracking-tight">
          {{-- {{ $mainTitle }}<span class="text-neutral-400 dark:text-neutral-500 ml-1">{{ $lastWord }}</span> --}}
          UKKT 01
        </span>
      </a>

      {{-- Navigasi desktop dengan mega menu --}}
      <div class="relative hidden self-stretch items-center md:flex">
        <ul class="flex h-full items-center gap-1">
          <li><a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'nav-active' : '' }}">Beranda</a></li>

          {{-- Program --}}
          <li data-mega-item class="mega-item">
            <button type="button" data-mega-toggle aria-expanded="false" aria-haspopup="true"
                    class="nav-link inline-flex items-center gap-1 {{ $isActiveClass('program') }}">
              Program
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3 transition-transform duration-200"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
            </button>

            <div class="mega-panel">
              <div class="grid gap-x-8 gap-y-6 sm:grid-cols-2 lg:grid-cols-[1.1fr_0.9fr_1.4fr]">
                <div>
                  <p class="mega-heading">Divisi Kerja</p>
                  <ul class="mt-3 space-y-0.5">
                    @foreach ($megaProgramCategories->take(6) as $category)
                      <li>
                        <a href="{{ route('program', ['kategori' => $category->slug]) }}" class="mega-link">{{ $category->name }}</a>
                      </li>
                    @endforeach
                  </ul>
                </div>
                <div>
                  <p class="mega-heading">Informasi</p>
                  <ul class="mt-3 space-y-0.5">
                    <li><a href="{{ route('program') }}" class="mega-link">Semua Program</a></li>
                    <li><a href="{{ route('program') }}#agenda" class="mega-link">Agenda Terdekat</a></li>
                  </ul>
                  <a href="{{ route('gabung') }}#form-gabung" class="mt-5 block rounded-2xl bg-neutral-100 p-4 transition hover:bg-neutral-200 dark:bg-neutral-900 dark:hover:bg-neutral-800">
                    <span class="block font-display text-sm font-bold">Mau ikut kegiatan?</span>
                    <span class="mt-0.5 block text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">Daftar jadi anggota, gratis.</span>
                  </a>
                </div>
                @if ($navFeaturedProgram)
                  <a href="{{ route('program.show', $navFeaturedProgram->slug) }}" class="group block overflow-hidden rounded-2xl border border-neutral-200 transition hover:border-neutral-900 sm:col-span-2 lg:col-span-1 dark:border-neutral-800 dark:hover:border-neutral-500">
                    <img src="{{ $navFeaturedProgram->image_url }}" alt="" loading="lazy" class="aspect-video w-full object-cover grayscale transition duration-500 group-hover:scale-105 group-hover:grayscale-0" />
                    <div class="p-4">
                      <p class="text-[10px] font-semibold uppercase tracking-wider text-neutral-400">Program Unggulan</p>
                      <h3 class="mt-1 font-display text-base font-semibold">{{ $navFeaturedProgram->title }}</h3>
                      <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-neutral-500 dark:text-neutral-400">{{ $navFeaturedProgram->description }}</p>
                    </div>
                  </a>
                @endif
              </div>
            </div>
          </li>

          {{-- Galeri --}}
          <li data-mega-item class="mega-item">
            <button type="button" data-mega-toggle aria-expanded="false" aria-haspopup="true"
                    class="nav-link inline-flex items-center gap-1 {{ $isActiveClass('galeri') }}">
              Galeri
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3 transition-transform duration-200"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
            </button>

            <div class="mega-panel">
              <div class="grid gap-x-8 gap-y-6 sm:grid-cols-[1fr_1.2fr]">
                <div>
                  <p class="mega-heading">Jelajahi Foto</p>
                  <ul class="mt-3 space-y-0.5">
                    <li><a href="{{ route('galeri') }}" class="mega-link">Semua Foto</a></li>
                    @foreach ($navGalleryCategories as $category)
                      <li><a href="{{ route('galeri', ['kategori' => $category->slug]) }}" class="mega-link">{{ $category->name }}</a></li>
                    @endforeach
                  </ul>
                </div>
                <div>
                  <p class="mega-heading">Momen Terbaru</p>
                  <div class="mt-3 grid grid-cols-4 gap-2">
                    @foreach ($navGalleryPhotos as $photo)
                      <a href="{{ route('galeri') }}" class="overflow-hidden rounded-xl">
                        <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" loading="lazy" class="aspect-square w-full object-cover grayscale transition duration-500 hover:scale-110 hover:grayscale-0" />
                      </a>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
          </li>

          {{-- Blog --}}
          <li data-mega-item class="mega-item">
            <button type="button" data-mega-toggle aria-expanded="false" aria-haspopup="true"
                    class="nav-link inline-flex items-center gap-1 {{ $isActiveClass('blog') }}">
              Blog
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3 transition-transform duration-200"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
            </button>

            <div class="mega-panel">
              <div class="flex items-center justify-between gap-4">
                <p class="mega-heading">Artikel Terbaru</p>
                <a href="{{ route('blog') }}" class="text-xs font-semibold underline-offset-4 hover:underline">Semua Artikel &rarr;</a>
              </div>
              <div class="mt-4 grid gap-4 sm:grid-cols-3">
                @forelse ($navLatestPosts as $post)
                  <a href="{{ route('blog.show', $post->slug) }}" class="group block overflow-hidden rounded-2xl border border-neutral-200 transition hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500">
                    <img src="{{ $post->image_url }}" alt="" loading="lazy" class="aspect-video w-full object-cover grayscale transition duration-500 group-hover:scale-105 group-hover:grayscale-0" />
                    <div class="p-3.5">
                      <h3 class="line-clamp-2 text-sm font-semibold leading-snug">{{ $post->title }}</h3>
                      <time datetime="{{ $post->published_at->toDateString() }}" class="mt-1.5 block text-[11px] uppercase tracking-wider text-neutral-400">{{ $post->published_at->locale('id')->translatedFormat('d M Y') }}</time>
                    </div>
                  </a>
                @empty
                  <p class="col-span-full py-6 text-center text-sm text-neutral-400 sm:col-span-3">Belum ada artikel.</p>
                @endforelse
              </div>
            </div>
          </li>

          {{-- Tentang --}}
          <li data-mega-item class="mega-item">
            <button type="button" data-mega-toggle aria-expanded="false" aria-haspopup="true"
                    class="nav-link inline-flex items-center gap-1 {{ $isActiveClass('tentang') }}">
              Tentang
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3 transition-transform duration-200"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
            </button>

            <div class="mega-panel compact">
              <p class="mega-heading">Kenali Kami</p>
              <ul class="mt-3 space-y-0.5">
                <li><a href="{{ route('tentang') }}" class="mega-link">Profil Organisasi</a></li>
                <li><a href="{{ route('tentang') }}#sejarah" class="mega-link">Sejarah &amp; Milestone</a></li>
                <li><a href="{{ route('tentang') }}#visi" class="mega-link">Visi &amp; Misi</a></li>
                <li><a href="{{ route('tentang') }}#pengurus" class="mega-link">Struktur Pengurus</a></li>
                <li><a href="{{ route('home') }}#testimoni" class="mega-link">Kata Mereka</a></li>
                <li><a href="{{ route('kontak') }}#faq" class="mega-link">FAQ</a></li>
              </ul>
            </div>
          </li>

          <li><a href="{{ route('kontak') }}" class="nav-link {{ request()->routeIs('kontak') ? 'nav-active' : '' }}">Kontak</a></li>
        </ul>
      </div>

      <div class="flex items-center gap-2">
        <button id="theme-toggle" type="button" aria-label="Ganti tema terang/gelap"
          class="grid size-10 place-items-center rounded-full border border-neutral-200 transition hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="hidden size-[18px] dark:block">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"/>
          </svg>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-[18px] dark:hidden">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z"/>
          </svg>
        </button>

        <a href="{{ route('gabung') }}#form-gabung" class="hidden items-center gap-1.5 rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700 sm:inline-flex dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
          Gabung
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
        </a>

        <button id="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" aria-label="Buka menu navigasi"
          class="grid size-10 place-items-center rounded-full border border-neutral-200 transition hover:border-neutral-900 md:hidden dark:border-neutral-800 dark:hover:border-neutral-500">
          <svg id="icon-menu-open" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
          <svg id="icon-menu-close" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="hidden size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
        </button>
      </div>
    </nav>

    {{-- Menu mobile: akordeon kelompok --}}
    <div id="mobile-menu" class="mobile-menu md:hidden">
      <div class="menu-scroll max-h-[calc(100vh-5rem)] overflow-y-auto px-4 pb-6 pt-1">
        <details class="mobile-group" open>
          <summary>
            Jelajah
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
          </summary>
          <ul class="group-body space-y-0.5">
            <li><a href="{{ route('home') }}" class="block rounded-xl px-3 py-2.5 text-sm {{ request()->routeIs('home') ? 'bg-neutral-100 font-semibold dark:bg-neutral-900' : '' }}">Beranda</a></li>
            <li><a href="{{ route('tentang') }}" class="block rounded-xl px-3 py-2.5 text-sm {{ request()->routeIs('tentang') ? 'bg-neutral-100 font-semibold dark:bg-neutral-900' : '' }}">Tentang Kami</a></li>
            <li><a href="{{ route('kontak') }}" class="block rounded-xl px-3 py-2.5 text-sm {{ request()->routeIs('kontak') ? 'bg-neutral-100 font-semibold dark:bg-neutral-900' : '' }}">Kontak</a></li>
            <li><a href="{{ route('kontak') }}#faq" class="block rounded-xl px-3 py-2.5 pl-6 text-sm text-neutral-500 transition hover:bg-neutral-100 dark:text-neutral-400 dark:hover:bg-neutral-900">FAQ</a></li>
          </ul>
        </details>

        <details class="mobile-group">
          <summary>
            Program
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
          </summary>
          <div class="group-body">
            <div class="flex flex-wrap gap-2">
              <a href="{{ route('program') }}" class="filter-btn {{ !request('kategori') && request()->routeIs('program*') ? 'is-active' : '' }}">Semua</a>
              @foreach ($megaProgramCategories->take(6) as $category)
                <a href="{{ route('program', ['kategori' => $category->slug]) }}" class="filter-btn {{ request('kategori') === $category->slug ? 'is-active' : '' }}">{{ $category->name }}</a>
              @endforeach
            </div>
          </div>
        </details>

        <details class="mobile-group">
          <summary>
            Galeri
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
          </summary>
          <div class="group-body">
            <div class="flex flex-wrap gap-2">
              <a href="{{ route('galeri') }}" class="filter-btn {{ !request('kategori') && request()->routeIs('galeri') ? 'is-active' : '' }}">Semua</a>
              @foreach ($navGalleryCategories as $category)
                <a href="{{ route('galeri', ['kategori' => $category->slug]) }}" class="filter-btn {{ request('kategori') === $category->slug ? 'is-active' : '' }}">{{ $category->name }}</a>
              @endforeach
            </div>
            @if ($navGalleryPhotos->isNotEmpty())
              <div class="mt-3 grid grid-cols-4 gap-2">
                @foreach ($navGalleryPhotos as $photo)
                  <a href="{{ route('galeri') }}" class="overflow-hidden rounded-xl">
                    <img src="{{ $photo->image_url }}" alt="{{ $photo->title }}" loading="lazy" class="aspect-square w-full object-cover grayscale transition duration-500 hover:scale-110 hover:grayscale-0" />
                  </a>
                @endforeach
              </div>
            @endif
          </div>
        </details>

        <details class="mobile-group">
          <summary>
            Blog
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
          </summary>
          <ul class="group-body space-y-0.5">
            <li><a href="{{ route('blog') }}" class="block rounded-xl px-3 py-2.5 text-sm {{ request()->routeIs('blog*') ? 'bg-neutral-100 font-semibold dark:bg-neutral-900' : '' }}">Semua Artikel</a></li>
            @foreach ($navLatestPosts->take(2) as $post)
              <li>
                <a href="{{ route('blog.show', $post->slug) }}" class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-neutral-100 dark:hover:bg-neutral-900">
                  <img src="{{ $post->image_url }}" alt="" loading="lazy" class="size-14 shrink-0 rounded-lg object-cover grayscale" />
                  <span class="min-w-0">
                    <span class="line-clamp-2 block text-xs font-semibold leading-snug">{{ $post->title }}</span>
                    <time datetime="{{ $post->published_at->toDateString() }}" class="mt-0.5 block text-[10px] uppercase tracking-wider text-neutral-400">{{ $post->published_at->locale('id')->translatedFormat('d M Y') }}</time>
                  </span>
                </a>
              </li>
            @endforeach
          </ul>
        </details>

        <a href="{{ route('gabung') }}#form-gabung" class="mt-4 flex items-center justify-between gap-3 rounded-2xl bg-neutral-900 px-5 py-4 text-white transition hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
          <span>
            <span class="block font-display text-sm font-bold">Mau ikut kegiatan?</span>
            <span class="mt-0.5 block text-xs opacity-60">Gabung jadi anggota, gratis.</span>
          </span>
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4 shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
        </a>
      </div>
    </div>
  </div>
</header>
