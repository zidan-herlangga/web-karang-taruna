@php
  $siteName = $settings->site_name ?? 'Unit Kerja Karang Taruna 01';
  $parts = explode(' ', $siteName);
  $lastWord = array_pop($parts);
  $mainTitle = implode(' ', $parts);
@endphp

<footer class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6">
    <div class="grid gap-10 md:grid-cols-12">
      <div class="md:col-span-5">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
          {{-- <span class="grid size-9 shrink-0 place-items-center rounded-xl bg-neutral-900 font-display text-sm font-bold text-white dark:bg-white dark:text-neutral-900">TM</span> --}}
          <span class="font-display text-lg font-bold tracking-tight">{{ $mainTitle }}<span class="text-neutral-400 dark:text-neutral-500 ml-1">{{ $lastWord}}</span></span>
        </a>
        <p class="mt-4 max-w-sm text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">
          {{ $site->about_text }}
        </p>
        <div class="mt-6 flex flex-wrap gap-2">
          @if ($site->instagram)
            <a href="{{ $site->instagram }}" target="_blank" rel="noopener" class="rounded-full border border-neutral-300 px-4 py-1.5 text-xs font-medium transition hover:border-neutral-900 hover:bg-neutral-900 hover:text-white dark:border-neutral-700 dark:hover:border-white dark:hover:bg-white dark:hover:text-neutral-900">Instagram</a>
          @endif
          @if ($site->tiktok)
            <a href="{{ $site->tiktok }}" target="_blank" rel="noopener" class="rounded-full border border-neutral-300 px-4 py-1.5 text-xs font-medium transition hover:border-neutral-900 hover:bg-neutral-900 hover:text-white dark:border-neutral-700 dark:hover:border-white dark:hover:bg-white dark:hover:text-neutral-900">TikTok</a>
          @endif
          @if ($site->youtube)
            <a href="{{ $site->youtube }}" target="_blank" rel="noopener" class="rounded-full border border-neutral-300 px-4 py-1.5 text-xs font-medium transition hover:border-neutral-900 hover:bg-neutral-900 hover:text-white dark:border-neutral-700 dark:hover:border-white dark:hover:bg-white dark:hover:text-neutral-900">YouTube</a>
          @endif
          @if ($site->phone)
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $site->phone) }}" target="_blank" rel="noopener" class="rounded-full border border-neutral-300 px-4 py-1.5 text-xs font-medium transition hover:border-neutral-900 hover:bg-neutral-900 hover:text-white dark:border-neutral-700 dark:hover:border-white dark:hover:bg-white dark:hover:text-neutral-900">WhatsApp</a>
          @endif
        </div>
      </div>

      <nav class="md:col-span-2" aria-label="Navigasi footer">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Navigasi</h3>
        <ul class="mt-4 space-y-2.5 text-sm">
          <li><a href="{{ route('home') }}" class="text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Beranda</a></li>
          <li><a href="{{ route('tentang') }}" class="text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Tentang</a></li>
          <li><a href="{{ route('program') }}" class="text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Program</a></li>
          <li><a href="{{ route('galeri') }}" class="text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Galeri</a></li>
          <li><a href="{{ route('blog') }}" class="text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Blog</a></li>
          <li><a href="{{ route('kontak') }}" class="text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Kontak</a></li>
        </ul>
      </nav>

      <nav class="md:col-span-2" aria-label="Program footer">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Program</h3>
        <ul class="mt-4 space-y-2.5 text-sm">
          @forelse ($footerPrograms as $fp)
            <li><a href="{{ route('program') }}#program-{{ $fp->slug }}" class="text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">{{ Str::limit($fp->title, 22) }}</a></li>
          @empty
            <li><a href="{{ route('program') }}" class="text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Semua Program</a></li>
          @endforelse
        </ul>
      </nav>

      <div class="md:col-span-3">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Sekretariat</h3>
        <ul class="mt-4 space-y-3 text-sm text-neutral-500 dark:text-neutral-400">
          <li class="flex items-start gap-2.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="mt-0.5 size-4 shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
            {{ $site->address }}
          </li>
          <li class="flex items-start gap-2.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="mt-0.5 size-4 shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
            {{ $site->email }}
          </li>
          <li class="flex items-start gap-2.5">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="mt-0.5 size-4 shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
            {{ $site->phone }}
          </li>
        </ul>
      </div>
    </div>

    <div class="mt-12 flex flex-col items-center justify-between gap-3 border-t border-neutral-200 pt-6 text-xs text-neutral-500 sm:flex-row dark:border-neutral-800 dark:text-neutral-400">
      <p>&#169; <span id="year">{{ date('Y') }}</span> {{ $site->site_name }}. Hak cipta dilindungi.</p>
      <p>Develop by <a href="https://zidanherlangga.vercel.app">Zidan Herlangga</a></p>
    </div>
  </div>
</footer>
