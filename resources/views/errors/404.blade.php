@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan | ' . $site->site_name)
@section('robots', 'noindex, nofollow')

<section class="relative grid min-h-[70vh] place-items-center overflow-hidden px-4 pt-32 pb-20 sm:pt-40">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <div class="reveal relative text-center">
    <p class="font-display text-[6rem] font-bold leading-none tracking-tight sm:text-[9rem]">
      4<em class="font-accent font-normal italic">0</em>4
    </p>
    <h1 class="mt-2 font-display text-xl font-bold tracking-tight sm:text-2xl">
      Halaman ini kayaknya masih kosong.
    </h1>
    <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">
      Mungkin alamatnya salah ketik, atau halamannya memang belum dibuat.
      Yuk kembali ke jalur utama.
    </p>
    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
      <a href="{{ route('home') }}" class="inline-flex items-center gap-2 rounded-full bg-neutral-900 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
        Kembali ke Beranda
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
      </a>
      <a href="{{ route('program') }}" class="inline-flex items-center gap-2 rounded-full border border-neutral-300 px-7 py-3.5 text-sm font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">
        Lihat Program
      </a>
    </div>
  </div>
</section>
