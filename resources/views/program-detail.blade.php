@extends('layouts.app')

@section('title', $program->title . ' | ' . $setting->site_name)
@section('description', Str::limit($program->description, 155))
@if ($program->image)
    @section('og-image', $program->image_url)
@endif

@php
    $breadcrumbJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Program', 'item' => route('program')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $program->title],
        ],
    ];
@endphp

@section('head')
    <script type="application/ld+json">{!! json_encode($breadcrumbJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

<section class="relative overflow-hidden pb-12 pt-32 sm:pt-40">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
    <p class="reveal text-xs font-medium uppercase tracking-[0.22em] text-neutral-400">
      <a href="{{ route('home') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Beranda</a>
      <span class="mx-2">/</span><a href="{{ route('program') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Program</a>
      <span class="mx-2">/</span>{{ Str::limit($program->title, 24) }}
    </p>
    <h1 class="reveal mt-5 max-w-3xl font-display text-4xl font-bold leading-[1.08] tracking-tight sm:text-6xl" data-delay="100">
      {{ $program->title }}
    </h1>
    <div class="reveal mt-5 flex flex-wrap items-center gap-3" data-delay="150">
      @if ($program->category)
        <span class="rounded-full border border-neutral-200 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-neutral-500 dark:border-neutral-700 dark:text-neutral-400">{{ $program->category->name }}</span>
      @endif
      @if ($program->schedule_text)
        <span class="inline-flex items-center gap-2 rounded-full border border-neutral-200 px-3.5 py-1.5 text-xs font-medium text-neutral-500 dark:border-neutral-700 dark:text-neutral-400">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/><circle cx="12" cy="12" r="9"/></svg>
          {{ $program->schedule_text }}
        </span>
      @endif
    </div>
  </div>
</section>

<section class="mx-auto max-w-6xl px-4 sm:px-6">
  @if ($program->image)
    <img src="{{ $program->image_url }}" alt="{{ $program->title }}"
         class="reveal aspect-video w-full rounded-[2rem] border border-neutral-200 object-cover grayscale transition duration-700 hover:grayscale-0 dark:border-neutral-800" />
  @endif
</section>

<section class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:py-20">
  <h2 class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
    <span class="h-px w-8 bg-current"></span>Tentang Program
  </h2>
  <p class="reveal mt-6 whitespace-pre-line text-lg leading-relaxed text-neutral-600 dark:text-neutral-300">
    {{ $program->description }}
  </p>

  <div class="reveal mt-10 flex flex-wrap items-center gap-3">
    <a href="{{ route('kontak') }}#form-kontak" class="inline-flex items-center gap-2 rounded-full bg-neutral-900 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
      Ikut Program Ini
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
    </a>
    <a href="{{ route('galeri') }}" class="inline-flex items-center gap-2 rounded-full border border-neutral-300 px-7 py-3.5 text-sm font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">
      Lihat Dokumentasi
    </a>
  </div>
</section>

@if ($related->isNotEmpty())
  <section class="border-t border-neutral-200 dark:border-neutral-800">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
      <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
        <span class="h-px w-8 bg-current"></span>Program Lain di {{ $program->category?->name }}
      </p>
      <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($related as $item)
          <a href="{{ route('program.show', $item->slug) }}" class="group overflow-hidden rounded-3xl border border-neutral-200 transition duration-300 hover:-translate-y-1.5 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500">
            <div class="overflow-hidden">
              <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy"
                   class="aspect-video w-full object-cover grayscale transition duration-500 group-hover:scale-105 group-hover:grayscale-0" />
            </div>
            <div class="p-6">
              <h3 class="font-display text-lg font-semibold">{{ $item->title }}</h3>
              <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">{{ $item->description }}</p>
            </div>
          </a>
        @endforeach
      </div>
      <div class="mt-10">
        <a href="{{ route('program') }}" class="reveal inline-flex items-center gap-2 rounded-full border border-neutral-300 px-6 py-3 text-sm font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">
          Semua Program
        </a>
      </div>
    </div>
  </section>
@endif

<section class="mx-auto max-w-6xl px-4 pb-24 sm:px-6">
  <div class="reveal relative overflow-hidden rounded-[2.5rem] bg-neutral-900 px-6 py-14 text-center text-white sm:px-16 dark:bg-white dark:text-neutral-900">
    <div class="bg-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
    <div class="relative">
      <h2 class="mx-auto max-w-xl font-display text-2xl font-bold tracking-tight sm:text-3xl">
        Ada pertanyaan soal {{ $program->title }}?
      </h2>
      <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed opacity-60">
        Hubungi kami — biasanya dibalas dalam satu hari kerja.
      </p>
      <a href="{{ route('kontak') }}#form-kontak" class="mt-7 inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-neutral-900 transition hover:bg-neutral-200 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-800">
        Hubungi Kami
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
      </a>
    </div>
  </div>
</section>
