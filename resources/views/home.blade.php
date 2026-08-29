@extends('layouts.app')

@section('title', $setting->site_name . ' — ' . $setting->tagline)
@section('description', Str::limit($setting->hero_subtitle, 155))

@php
    $programIcons = [
        'olahraga' => '<path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z"/>',
        'seni-budaya' => '<path stroke-linecap="round" stroke-linejoin="round" d="m9 9 10.5-3m0 6.553v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 1 1-.99-3.467l2.31-.66a2.25 2.25 0 0 0 1.632-2.163Zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 0 1-.99-3.467l2.31-.66A2.25 2.25 0 0 0 9 15.553Z"/>',
        'pendidikan' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5"/>',
        'sosial' => '<path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>',
        'keagamaan' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z"/>',
        'lingkungan' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0-18c2.5 2.2 4 5.4 4 9s-1.5 6.8-4 9m0-18c-2.5 2.2-4 5.4-4 9s1.5 6.8 4 9M3.35 9h17.3M3.35 15h17.3"/>',
    ];
    $defaultIcon = $programIcons['olahraga'];
    $heroTitle = preg_replace('/\*(.+?)\*/', '<em class="font-accent font-normal italic">$1</em>', e($setting->hero_title));
@endphp

{{-- Hero Section --}}
<section class="relative overflow-hidden pb-24 pt-36 sm:pb-32 sm:pt-44">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>

  <div class="relative mx-auto grid max-w-6xl items-center gap-16 px-4 sm:px-6 lg:grid-cols-2 lg:gap-12">
    <div>
      <p class="reveal inline-flex items-center gap-2.5 rounded-full border border-neutral-200 px-4 py-1.5 text-xs font-medium uppercase tracking-[0.2em] text-neutral-500 dark:border-neutral-800 dark:text-neutral-400">
        <span class="size-1.5 animate-pulse rounded-full bg-neutral-900 dark:bg-white"></span>
        Organisasi Kepemudaan — Sejak {{ $setting->est_year }}
      </p>

      <h1 class="reveal mt-7 font-display text-[2.75rem] font-bold leading-[1.05] tracking-[-0.02em] sm:text-6xl lg:text-[4.5rem]" data-delay="100">
        {!! $heroTitle !!}
      </h1>

      <p class="reveal mt-7 max-w-lg text-base leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
        {{ $setting->hero_subtitle }}
      </p>

      <div class="reveal mt-10 flex flex-wrap items-center gap-4" data-delay="300">
        <a href="{{ route('gabung') }}#form-gabung" class="inline-flex items-center gap-2.5 rounded-full bg-neutral-900 px-8 py-4 text-sm font-semibold text-white transition hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
          Gabung Sekarang
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
        </a>
        <a href="{{ route('program') }}" class="inline-flex items-center gap-2.5 rounded-full border border-neutral-300 px-8 py-4 text-sm font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">
          Jelajahi Program
        </a>
      </div>

      <div class="reveal mt-12 flex items-center gap-5" data-delay="400">
        <div class="flex -space-x-3">
          <span class="grid size-10 place-items-center rounded-full border-2 border-white bg-neutral-200 text-[11px] font-bold text-neutral-700 dark:border-neutral-950 dark:bg-neutral-800 dark:text-neutral-200">RP</span>
          <span class="grid size-10 place-items-center rounded-full border-2 border-white bg-neutral-300 text-[11px] font-bold text-neutral-700 dark:border-neutral-950 dark:bg-neutral-700 dark:text-neutral-200">DR</span>
          <span class="grid size-10 place-items-center rounded-full border-2 border-white bg-neutral-400 text-[11px] font-bold text-white dark:border-neutral-950 dark:bg-neutral-600 dark:text-white">FN</span>
          <span class="grid size-10 place-items-center rounded-full border-2 border-white bg-neutral-900 text-[11px] font-bold text-white dark:border-neutral-950 dark:bg-white dark:text-neutral-900">+116</span>
        </div>
        <p class="text-sm leading-snug text-neutral-500 dark:text-neutral-400">
          Dipercaya <span class="font-semibold text-neutral-900 dark:text-white">{{ ($stats->firstWhere('label', 'Anggota Aktif')->target ?? 120) . '+' }} anggota aktif</span><br class="hidden sm:block" /> dari 8 dusun di Desa Sukamaju
        </p>
      </div>
    </div>

    <div class="reveal relative mx-auto w-full max-w-md lg:max-w-none" data-delay="250">
      <div class="overflow-hidden rounded-[2rem] border border-neutral-200 dark:border-neutral-800">
        <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=1100&auto=format&fit=crop"
             alt="Anggota karang taruna melompat gembira bersama-sama"
             class="aspect-[4/5] w-full object-cover" />
      </div>
      <div class="absolute -bottom-10 -left-6 hidden w-48 overflow-hidden rounded-2xl border-4 border-white shadow-xl sm:block lg:-left-12 dark:border-neutral-950">
        <img src="https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?q=80&w=600&auto=format&fit=crop"
             alt="Pentas seni musik malam budaya" class="aspect-square w-full object-cover grayscale" loading="lazy" />
      </div>
      <div class="absolute -right-4 top-8 rotate-3 rounded-2xl border border-neutral-200 bg-white/90 px-6 py-5 shadow-lg backdrop-blur lg:-right-8 dark:border-neutral-800 dark:bg-neutral-900/90">
        <p class="font-display text-3xl font-bold tabular">{{ date('Y') - $setting->est_year }}</p>
        <p class="mt-1.5 text-xs leading-snug text-neutral-500 dark:text-neutral-400">tahun mengabdi<br />untuk kampung</p>
      </div>
    </div>
  </div>
</section>

{{-- Marquee --}}
<section class="marquee overflow-hidden border-y border-neutral-200 py-5 dark:border-neutral-800" aria-hidden="true">
  <div class="marquee-track">
    @foreach ([0, 1] as $dup)
      <div class="flex shrink-0 items-center gap-10 pr-10 font-display text-sm font-semibold uppercase tracking-[0.25em] text-neutral-400 dark:text-neutral-600">
        @foreach ($categories as $category)
          <span>{{ $category->name }}</span><span>&#10022;</span>
        @endforeach
      </div>
    @endforeach
  </div>
</section>

{{-- About Section --}}
<section class="mx-auto max-w-6xl px-4 py-24 sm:px-6 sm:py-32">
  <div class="grid items-center gap-16 lg:grid-cols-2 lg:gap-24">
    <div class="reveal relative">
      <div class="overflow-hidden rounded-[2rem] border border-neutral-200 dark:border-neutral-800">
        <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=1100&auto=format&fit=crop"
             alt="Tangan-tangan pemuda menumpuk menandakan solidaritas"
             class="aspect-[4/3] w-full object-cover grayscale transition duration-500 hover:grayscale-0" loading="lazy" />
      </div>
      <div class="absolute -bottom-7 right-6 rounded-2xl bg-neutral-900 px-7 py-5 text-white shadow-xl dark:bg-white dark:text-neutral-900">
        <p class="font-display text-xl font-bold">Est. {{ $setting->est_year }}</p>
      </div>
    </div>

    <div>
      <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
        <span class="h-px w-8 bg-current"></span>(01) — Tentang Kami
      </p>
      <h2 class="reveal mt-5 font-display text-3xl font-bold tracking-[-0.015em] sm:text-4xl lg:text-[2.75rem]" data-delay="100">
        {{ $setting->about_title }}
      </h2>
      <p class="reveal mt-6 leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
        {{ $setting->about_text }}
      </p>
      <ul class="reveal mt-8 space-y-4" data-delay="300">
        <li class="flex items-start gap-3.5 text-sm">
          <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-neutral-900 text-white dark:bg-white dark:text-neutral-900">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
          </span>
          Terbuka untuk pemuda usia 14–35 tahun dari semua dusun
        </li>
        <li class="flex items-start gap-3.5 text-sm">
          <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-neutral-900 text-white dark:bg-white dark:text-neutral-900">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
          </span>
          6 divisi kerja aktif dengan program rutin setiap bulan
        </li>
        <li class="flex items-start gap-3.5 text-sm">
          <span class="mt-0.5 grid size-5 shrink-0 place-items-center rounded-full bg-neutral-900 text-white dark:bg-white dark:text-neutral-900">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="size-3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
          </span>
          Juara II Karang Taruna Teladan Tingkat Provinsi 2023
        </li>
      </ul>
      <a href="{{ route('tentang') }}" class="reveal mt-10 inline-flex items-center gap-2 text-sm font-semibold underline-offset-4 hover:underline" data-delay="400">
        Kenali kami lebih dekat
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5 19.5 4.5m0 0H8.25m11.25 0v11.25"/></svg>
      </a>
    </div>
  </div>
</section>

{{-- Stats Section --}}
<section class="border-y border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto grid max-w-6xl grid-cols-2 gap-y-14 px-4 py-20 text-center sm:px-6 lg:grid-cols-4">
    @foreach ($stats as $index => $stat)
      <div class="reveal" @if ($index % 4 !== 0) data-delay="{{ ($index % 4) * 100 }}" @endif>
        <p class="font-display text-4xl font-bold tracking-[-0.02em] sm:text-5xl lg:text-6xl"><span class="tabular" data-counter data-target="{{ $stat->target }}">0</span>@if ($stat->suffix)<span class="text-neutral-400">{{ $stat->suffix }}</span>@endif</p>
        <p class="mt-3 text-sm text-neutral-500 dark:text-neutral-400">{{ $stat->label }}</p>
      </div>
    @endforeach
  </div>
</section>

{{-- Programs Section --}}
<section class="mx-auto max-w-6xl px-4 py-24 sm:px-6 sm:py-32">
  <div class="flex flex-wrap items-end justify-between gap-6">
    <div>
      <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
        <span class="h-px w-8 bg-current"></span>(02) — Program Unggulan
      </p>
      <h2 class="reveal mt-5 max-w-xl font-display text-3xl font-bold tracking-[-0.015em] sm:text-4xl lg:text-[2.75rem]" data-delay="100">
        Enam gerakan, satu tujuan: kampung yang lebih hidup.
      </h2>
    </div>
    <a href="{{ route('program') }}" class="reveal inline-flex items-center gap-2.5 rounded-full border border-neutral-300 px-7 py-3.5 text-sm font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white" data-delay="200">
      Lihat Semua Program
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5 19.5 4.5m0 0H8.25m11.25 0v11.25"/></svg>
    </a>
  </div>

  <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($programs as $index => $program)
      <article id="program-{{ $program->slug }}" class="reveal group relative flex flex-col rounded-[1.75rem] border border-neutral-200 p-8 transition duration-300 hover:-translate-y-2 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500" @if (($index % 3) !== 0) data-delay="{{ ($index % 3) * 100 }}" @endif>
        <div class="mb-7 grid size-14 place-items-center rounded-2xl bg-neutral-100 transition group-hover:bg-neutral-900 group-hover:text-white dark:bg-neutral-900 dark:group-hover:bg-white dark:group-hover:text-neutral-900">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-7">{!! $programIcons[$program->category?->slug] ?? $defaultIcon !!}</svg>
        </div>
        <h3 class="font-display text-xl font-semibold tracking-[-0.01em]">{{ $program->title }}</h3>
        <p class="mt-3 flex-1 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">
          {{ $program->description }}
        </p>
        <span class="mt-7 w-fit rounded-full border border-neutral-200 px-3.5 py-1.5 text-[11px] font-medium uppercase tracking-wider text-neutral-500 dark:border-neutral-700 dark:text-neutral-400">{{ $program->category?->name }}</span>
        <a href="{{ route('program.show', $program->slug) }}" class="absolute inset-0" aria-label="Lihat detail {{ $program->title }}"></a>
      </article>
    @endforeach
  </div>
</section>

{{-- Gallery Section --}}
<section class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto max-w-6xl px-4 py-24 sm:px-6 sm:py-32">
    <div class="flex flex-wrap items-end justify-between gap-6">
      <div>
        <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
          <span class="h-px w-8 bg-current"></span>(03) — Galeri Kegiatan
        </p>
        <h2 class="reveal mt-5 font-display text-3xl font-bold tracking-[-0.015em] sm:text-4xl lg:text-[2.75rem]" data-delay="100">Momen yang kami banggakan.</h2>
      </div>
      <a href="{{ route('galeri') }}" class="reveal inline-flex items-center gap-2.5 rounded-full border border-neutral-300 px-7 py-3.5 text-sm font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white" data-delay="200">
        Buka Galeri
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5 19.5 4.5m0 0H8.25m11.25 0v11.25"/></svg>
      </a>
    </div>

    <div class="mt-14 grid grid-cols-2 gap-5 lg:grid-cols-4">
      @foreach ($galleryPreview as $index => $item)
        <a href="{{ route('galeri') }}" class="reveal group relative overflow-hidden rounded-2xl border border-neutral-200 dark:border-neutral-800" @if ($index !== 0) data-delay="{{ $index * 100 }}" @endif>
          <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy"
               class="aspect-[3/4] w-full object-cover grayscale transition duration-500 group-hover:scale-105 group-hover:grayscale-0" />
          <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/10 to-transparent"></div>
          <div class="absolute inset-x-0 bottom-0 p-5 text-left">
            <p class="text-sm font-semibold text-white">{{ Str::limit($item->title, 28) }}</p>
            <p class="mt-1 text-xs text-white/70">{{ $item->category?->name }}</p>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>

{{-- Testimonial Section --}}
@if ($testimonial)
  <section id="testimoni" class="mx-auto max-w-4xl px-4 py-24 text-center sm:px-6 sm:py-32">
    <p class="reveal font-accent text-8xl leading-none text-neutral-300 dark:text-neutral-700">&#8220;</p>
    <blockquote class="reveal -mt-6 font-display text-2xl font-semibold leading-snug tracking-[-0.01em] sm:text-4xl sm:leading-snug" data-delay="100">
      {{ $testimonial->quote }}
    </blockquote>
    <figcaption class="reveal mt-10 flex items-center justify-center gap-4" data-delay="200">
      <span class="grid size-12 place-items-center rounded-full bg-neutral-900 font-display text-sm font-bold text-white dark:bg-white dark:text-neutral-900">{{ $testimonial->initials }}</span>
      <span class="text-left">
        <span class="block text-sm font-semibold">{{ $testimonial->author }}</span>
        <span class="block text-xs text-neutral-500 dark:text-neutral-400">{{ $testimonial->role }}</span>
      </span>
    </figcaption>
  </section>
@endif

{{-- CTA Section --}}
<section class="mx-auto max-w-6xl px-4 pb-28 sm:px-6">
  <div class="reveal relative overflow-hidden rounded-[2.5rem] bg-neutral-900 px-8 py-20 text-center text-white sm:px-20 sm:py-28 dark:bg-white dark:text-neutral-900">
    <div class="bg-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
    <div class="relative">
      <h2 class="mx-auto max-w-2xl font-display text-3xl font-bold tracking-[-0.02em] sm:text-5xl sm:leading-[1.1]">
        Punya ide besar? <em class="font-accent font-normal italic">Mari eksekusi bareng.</em>
      </h2>
      <p class="mx-auto mt-6 max-w-xl text-sm leading-relaxed opacity-60 sm:text-base">
        Entah itu turnamen baru, pentas seni, atau program sosial — pintu kami
        selalu terbuka untuk anak muda yang mau bergerak.
      </p>
      <div class="mt-10 flex flex-wrap items-center justify-center gap-4">
        <a href="{{ route('kontak') }}#form-kontak" class="inline-flex items-center gap-2.5 rounded-full bg-white px-8 py-4 text-sm font-semibold text-neutral-900 transition hover:bg-neutral-200 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-800">
          Hubungi Kami
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
        </a>
        <a href="{{ route('program') }}" class="inline-flex items-center gap-2.5 rounded-full border border-white/30 px-8 py-4 text-sm font-semibold transition hover:border-white dark:border-neutral-900/20 dark:hover:border-neutral-900">
          Lihat Program
        </a>
      </div>
    </div>
  </div>
</section>
