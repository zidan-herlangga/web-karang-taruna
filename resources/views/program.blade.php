@extends('layouts.app')

@section('title', 'Program & Kegiatan | ' . $setting->site_name)
@section('description', 'Daftar program dan kegiatan rutin ' . $setting->site_name . ': olahraga, seni budaya, pendidikan, sosial, keagamaan, dan lingkungan.')

<section class="relative overflow-hidden pb-14 pt-32 sm:pt-40">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
    <p class="reveal text-xs font-medium uppercase tracking-[0.22em] text-neutral-400">
      <a href="{{ route('home') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Beranda</a>
      <span class="mx-2">/</span>Program
    </p>
    <h1 class="reveal mt-5 max-w-3xl font-display text-4xl font-bold leading-[1.08] tracking-tight sm:text-6xl" data-delay="100">
      Program yang berjalan, bukan sekadar <em class="font-accent font-normal italic">rencana.</em>
    </h1>
    <p class="reveal mt-6 max-w-2xl leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
      Enam divisi kerja dengan jadwal rutin bulanan dan tahunan. Semua terbuka untuk
      diikuti anggota baru — pilih yang paling cocok dengan minatmu.
    </p>
    @if ($selectedCategory)
      <div class="reveal mt-6 inline-flex items-center gap-3 rounded-full border border-neutral-300 px-4 py-2 text-sm dark:border-neutral-700" data-delay="250">
        <span class="text-neutral-500 dark:text-neutral-400">Divisi:</span>
        <span class="font-semibold">{{ $selectedCategory->name }}</span>
        <a href="{{ route('program') }}" class="ml-1 grid size-5 place-items-center rounded-full bg-neutral-900 text-white transition hover:bg-neutral-700 dark:bg-white dark:text-neutral-900" aria-label="Hapus filter">&times;</a>
      </div>
    @endif
  </div>
</section>

<section class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-24">
    <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
      @forelse ($programs as $index => $program)
        <a href="{{ route('program.show', $program->slug) }}" id="program-{{ $program->slug }}" class="reveal group block overflow-hidden rounded-3xl border border-neutral-200 transition duration-300 hover:-translate-y-1.5 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500" @if ($index % 3 !== 0) data-delay="{{ ($index % 3) * 100 }}" @endif>
          <div class="overflow-hidden">
            <img src="{{ $program->image_url }}" alt="{{ $program->title }}" loading="lazy"
                 class="aspect-video w-full object-cover grayscale transition duration-500 group-hover:scale-105 group-hover:grayscale-0" />
          </div>
          <div class="p-6">
            <div class="flex items-center justify-between gap-3">
              <h3 class="font-display text-lg font-semibold">{{ $program->title }}</h3>
              <span class="shrink-0 rounded-full border border-neutral-200 px-3 py-1 text-[10px] font-medium uppercase tracking-wider text-neutral-500 dark:border-neutral-700 dark:text-neutral-400">{{ $program->category?->name }}</span>
            </div>
            <p class="mt-2.5 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">
              {{ $program->description }}
            </p>
            @if ($program->schedule_text)
              <p class="mt-4 flex items-center gap-2 text-xs text-neutral-500 dark:text-neutral-400">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/><circle cx="12" cy="12" r="9"/></svg>
                {{ $program->schedule_text }}
              </p>
            @endif
          </div>
        </a>
      @empty
        <p class="col-span-full rounded-3xl border border-dashed border-neutral-300 p-10 text-center text-sm text-neutral-500 dark:border-neutral-700 dark:text-neutral-400">
          Belum ada program di divisi ini.@if ($selectedCategory) <a href="{{ route('program') }}" class="font-semibold underline underline-offset-4">Lihat semua program</a>@endif
        </p>
      @endforelse
    </div>
  </div>
</section>

@if ($agendas->isNotEmpty())
  <section id="agenda" class="border-t border-neutral-200 dark:border-neutral-800">
    <div class="mx-auto max-w-6xl px-4 py-20 sm:px-6 sm:py-28">
      <div class="flex flex-wrap items-end justify-between gap-6">
        <div>
          <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
            <span class="h-px w-8 bg-current"></span>Agenda Terdekat
          </p>
          <h2 class="reveal mt-4 font-display text-3xl font-bold tracking-tight sm:text-4xl" data-delay="100">
            Catat tanggalnya.
          </h2>
        </div>
        <a href="{{ route('kontak') }}#form-kontak" class="reveal inline-flex items-center gap-2 rounded-full border border-neutral-300 px-6 py-3 text-sm font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white" data-delay="200">
          Ajukan Ide Kegiatan
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5 19.5 4.5m0 0H8.25m11.25 0v11.25"/></svg>
        </a>
      </div>

      <div class="mt-12 border-t border-neutral-200 dark:border-neutral-800">
        @foreach ($agendas as $index => $agenda)
          @php $date = $agenda->event_date->locale('id'); @endphp
          <div class="reveal group grid grid-cols-[3.5rem_1fr_auto] items-center gap-5 border-b border-neutral-200 py-6 transition hover:bg-neutral-50 sm:grid-cols-[5rem_1fr_auto] sm:gap-8 sm:px-4 dark:border-neutral-800 dark:hover:bg-neutral-900/50" @if ($index !== 0) data-delay="{{ min($index * 100, 400) }}" @endif>
            <div class="text-center">
              <p class="font-display text-2xl font-bold leading-none tabular sm:text-3xl">{{ $date->translatedFormat('d') }}</p>
              <p class="mt-1 text-[11px] font-medium uppercase tracking-wider text-neutral-400">{{ $date->translatedFormat('M') }}</p>
            </div>
            <div>
              <h3 class="font-display text-base font-semibold underline-offset-4 sm:text-lg">{{ $agenda->title }}</h3>
              <p class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-neutral-500 dark:text-neutral-400">
                @if ($agenda->location)
                  <span class="flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    {{ $agenda->location }}
                  </span>
                @endif
                @if ($agenda->time_text)
                  <span class="flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/><circle cx="12" cy="12" r="9"/></svg>
                    {{ $agenda->time_text }}
                  </span>
                @endif
              </p>
            </div>
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-5 text-neutral-400"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
          </div>
        @endforeach
      </div>
    </div>
  </section>
@endif

<section class="mx-auto max-w-6xl px-4 pb-24 sm:px-6">
  <div class="reveal relative overflow-hidden rounded-[2.5rem] bg-neutral-900 px-6 py-16 text-center text-white sm:px-16 sm:py-20 dark:bg-white dark:text-neutral-900">
    <div class="bg-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
    <div class="relative">
      <h2 class="mx-auto max-w-xl font-display text-3xl font-bold tracking-tight sm:text-4xl">
        Semua program ini butuh orang seperti kamu.
      </h2>
      <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed opacity-60">
        Daftarkan dirimu lewat formulir online, atau mampir langsung ke sekretariat —
        disambut teh hangat, gratis.
      </p>
      <a href="{{ route('gabung') }}#form-gabung" class="mt-8 inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-neutral-900 transition hover:bg-neutral-200 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-800">
        Saya Mau Gabung
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
      </a>
    </div>
  </div>
</section>
