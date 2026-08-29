@php
  $siteName = $site->site_name ?? 'Unit Kerja Karang Taruna 01';
  $parts = explode(' ', $siteName);
  $lastWord = array_pop($parts);
  $mainTitle = implode(' ', $parts);
@endphp

<footer class="relative overflow-hidden border-t border-neutral-200 dark:border-neutral-800">
  {{-- Parallax blobs --}}
  <div class="pointer-events-none absolute inset-0" aria-hidden="true">
    <div class="footer-parallax absolute -left-40 top-0 size-[500px] rounded-full bg-neutral-900/[0.03] blur-[100px] dark:bg-white/[0.03]" data-speed="0.12"></div>
    <div class="footer-parallax absolute -bottom-32 -right-32 size-[400px] rounded-full bg-neutral-900/[0.03] blur-[100px] dark:bg-white/[0.03]" data-speed="0.08"></div>
  </div>

  <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
    {{-- Main grid --}}
    <div class="grid gap-10 py-16 sm:py-20 md:grid-cols-12 md:gap-8">
      {{-- Brand column --}}
      <div class="md:col-span-4 lg:col-span-5">
        <a href="{{ route('home') }}" class="reveal group inline-flex items-center gap-3">
          @if ($site->logo)
            <img src="{{ asset('storage/' . $site->logo) }}" alt="{{ $site->site_name }}" class="h-10 w-10 rounded-lg object-contain ring-1 ring-neutral-200 transition group-hover:ring-neutral-300 dark:ring-neutral-700 dark:group-hover:ring-neutral-600" />
          @else
            <span class="grid size-10 shrink-0 place-items-center rounded-lg bg-neutral-900 font-display text-xs font-bold text-white dark:bg-white dark:text-neutral-900">{{ mb_substr($siteName, 0, 2) }}</span>
          @endif
          <span class="font-display text-lg font-bold tracking-tight">{{ $mainTitle }}<span class="text-neutral-400 dark:text-neutral-500 ml-1">{{ $lastWord }}</span></span>
        </a>

        <p class="reveal mt-5 max-w-xs text-sm leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="100">
          {{ $site->about_text }}
        </p>

        <div class="reveal mt-6 flex gap-2" data-delay="200">
          @if ($site->instagram)
            <a href="{{ $site->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"
               class="grid size-9 place-items-center rounded-lg border border-neutral-200 text-neutral-400 transition hover:border-neutral-900 hover:text-neutral-900 dark:border-neutral-700 dark:hover:border-white dark:hover:text-white">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
            </a>
          @endif
          @if ($site->tiktok)
            <a href="{{ $site->tiktok }}" target="_blank" rel="noopener" aria-label="TikTok"
               class="grid size-9 place-items-center rounded-lg border border-neutral-200 text-neutral-400 transition hover:border-neutral-900 hover:text-neutral-900 dark:border-neutral-700 dark:hover:border-white dark:hover:text-white">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"/></svg>
            </a>
          @endif
          @if ($site->youtube)
            <a href="{{ $site->youtube }}" target="_blank" rel="noopener" aria-label="YouTube"
               class="grid size-9 place-items-center rounded-lg border border-neutral-200 text-neutral-400 transition hover:border-neutral-900 hover:text-neutral-900 dark:border-neutral-700 dark:hover:border-white dark:hover:text-white">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2.5 17a24.12 24.12 0 0 1 0-10 2 2 0 0 1 1.4-1.4 49.56 49.56 0 0 1 16.2 0A2 2 0 0 1 21.5 7a24.12 24.12 0 0 1 0 10 2 2 0 0 1-1.4 1.4 49.55 49.55 0 0 1-16.2 0A2 2 0 0 1 2.5 17"/><path d="m10 15 5-3-5-3z"/></svg>
            </a>
          @endif
          @if ($site->phone)
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $site->phone) }}" target="_blank" rel="noopener" aria-label="WhatsApp"
               class="grid size-9 place-items-center rounded-lg border border-neutral-200 text-neutral-400 transition hover:border-green-600 hover:bg-green-600 hover:text-white dark:border-neutral-700 dark:hover:border-green-500 dark:hover:bg-green-500">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </a>
          @endif
        </div>
      </div>

      {{-- Navigasi --}}
      <nav class="reveal md:col-span-2" data-delay="100" aria-label="Navigasi">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-neutral-900 dark:text-white">Navigasi</h3>
        <ul class="mt-4 space-y-2.5">
          @foreach (['Beranda' => 'home', 'Tentang' => 'tentang', 'Program' => 'program', 'Galeri' => 'galeri', 'Blog' => 'blog', 'Kontak' => 'kontak'] as $label => $route)
            <li><a href="{{ route($route) }}" class="text-sm text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">{{ $label }}</a></li>
          @endforeach
        </ul>
      </nav>

      {{-- Program --}}
      <nav class="reveal md:col-span-2" data-delay="200" aria-label="Program">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-neutral-900 dark:text-white">Program</h3>
        <ul class="mt-4 space-y-2.5">
          @forelse ($footerPrograms as $fp)
            <li><a href="{{ route('program') }}#program-{{ $fp->slug }}" class="text-sm text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">{{ Str::limit($fp->title, 24, '...') }}</a></li>
          @empty
            <li><a href="{{ route('program') }}" class="text-sm text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-400 dark:hover:text-white">Semua Program</a></li>
          @endforelse
        </ul>
      </nav>

      {{-- Kontak --}}
      <div class="reveal md:col-span-4 lg:col-span-3" data-delay="300">
        <h3 class="text-xs font-semibold uppercase tracking-wider text-neutral-900 dark:text-white">Kontak</h3>
        <ul class="mt-4 space-y-3 text-sm text-neutral-500 dark:text-neutral-400">
          @if ($site->address)
            <li class="flex gap-2.5">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0 text-neutral-400"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
              <span>{{ $site->address }}</span>
            </li>
          @endif
          @if ($site->email)
            <li class="flex gap-2.5">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0 text-neutral-400"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
              <a href="mailto:{{ $site->email }}" class="transition hover:text-neutral-900 dark:hover:text-white">{{ $site->email }}</a>
            </li>
          @endif
          @if ($site->phone)
            <li class="flex gap-2.5">
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="mt-0.5 size-4 shrink-0 text-neutral-400"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
              <a href="tel:{{ $site->phone }}" class="transition hover:text-neutral-900 dark:hover:text-white">{{ $site->phone }}</a>
            </li>
          @endif
        </ul>
      </div>
    </div>

    {{-- Bottom --}}
    <div class="flex flex-col items-center justify-between gap-3 border-t border-neutral-200 py-6 text-xs text-neutral-400 sm:flex-row dark:border-neutral-800">
      <p>&#169; <span id="year">{{ date('Y') }}</span> {{ $site->site_name }}. Hak cipta dilindungi.</p>
      <p>Dikembangkan oleh <a href="https://zidanherlangga.vercel.app" class="font-medium text-neutral-500 transition hover:text-neutral-900 dark:text-neutral-300 dark:hover:text-white">Zidan Herlangga</a></p>
    </div>
  </div>

  <script>
    (function () {
      var els = document.querySelectorAll('.footer-parallax');
      if (!els.length || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      var ticking = false;
      function onScroll() {
        if (ticking) return;
        ticking = true;
        requestAnimationFrame(function () {
          var footer = document.querySelector('footer');
          if (!footer) { ticking = false; return; }
          var rect = footer.getBoundingClientRect();
          var vh = window.innerHeight;
          if (rect.top > vh || rect.bottom < 0) { ticking = false; return; }
          var p = (vh - rect.top) / (vh + rect.height);
          els.forEach(function (el) {
            el.style.transform = 'translateY(' + ((p - 0.5) * 80 * (parseFloat(el.dataset.speed) || 0.1)) + 'px)';
          });
          ticking = false;
        });
      }
      window.addEventListener('scroll', onScroll, { passive: true });
      onScroll();
    })();
  </script>
</footer>
