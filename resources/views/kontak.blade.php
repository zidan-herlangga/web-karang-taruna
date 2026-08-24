@extends('layouts.app')

@section('title', 'Kontak & Gabung | ' . $setting->site_name)
@section('description', 'Hubungi ' . $setting->site_name . ': alamat sekretariat, email, telepon, dan formulir pendaftaran anggota baru Desa Sukamaju.')

@if ($faqs->isNotEmpty())
    @php
        $faqJsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faqs->map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq->question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => strip_tags($faq->answer),
                ],
            ])->all(),
        ];
    @endphp

    @section('head')
        <script type="application/ld+json">{!! json_encode($faqJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endsection
@endif

<section class="relative overflow-hidden pb-14 pt-32 sm:pt-40">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
    <p class="reveal text-xs font-medium uppercase tracking-[0.22em] text-neutral-400">
      <a href="{{ route('home') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Beranda</a>
      <span class="mx-2">/</span>Kontak
    </p>
    <h1 class="reveal mt-5 max-w-3xl font-display text-4xl font-bold leading-[1.08] tracking-tight sm:text-6xl" data-delay="100">
      Sapa kami, atau langsung <em class="font-accent font-normal italic">gabung.</em>
    </h1>
    <p class="reveal mt-6 max-w-2xl leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
      Ada ide kegiatan, pertanyaan, atau ingin jadi anggota? Isi formulir di bawah
      atau mampir ke sekretariat — kami balas secepatnya.
    </p>
  </div>
</section>

<section id="form-kontak" class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto grid max-w-6xl gap-12 px-4 py-20 sm:px-6 lg:grid-cols-5 lg:gap-16">
    <div class="lg:col-span-2">
      <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
        <span class="h-px w-8 bg-current"></span>Sekretariat
      </p>
      <h2 class="reveal mt-4 font-display text-3xl font-bold tracking-tight sm:text-4xl" data-delay="100">
        Selalu ada orang di pos.
      </h2>

      <ul class="reveal mt-8 space-y-4" data-delay="200">
        <li class="flex items-start gap-3.5 rounded-2xl border border-neutral-200 p-4 dark:border-neutral-800">
          <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-neutral-100 dark:bg-neutral-900">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
          </span>
          <span>
            <span class="block text-xs uppercase tracking-wider text-neutral-400">Alamat</span>
            <span class="mt-1 block text-sm font-medium">{{ $setting->address }}</span>
          </span>
        </li>
        <li class="flex items-start gap-3.5 rounded-2xl border border-neutral-200 p-4 dark:border-neutral-800">
          <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-neutral-100 dark:bg-neutral-900">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
          </span>
          <span>
            <span class="block text-xs uppercase tracking-wider text-neutral-400">Email</span>
            <a href="mailto:{{ $setting->email }}" class="mt-1 block text-sm font-medium underline-offset-4 hover:underline">{{ $setting->email }}</a>
          </span>
        </li>
        <li class="flex items-start gap-3.5 rounded-2xl border border-neutral-200 p-4 dark:border-neutral-800">
          <span class="grid size-10 shrink-0 place-items-center rounded-xl bg-neutral-100 dark:bg-neutral-900">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
          </span>
          <span>
            <span class="block text-xs uppercase tracking-wider text-neutral-400">Telepon / WhatsApp</span>
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $setting->phone) }}" target="_blank" rel="noopener" class="mt-1 block text-sm font-medium underline-offset-4 hover:underline">{{ $setting->phone }}</a>
          </span>
        </li>
      </ul>

      @if ($setting->map_embed_url)
        <div class="reveal mt-8 overflow-hidden rounded-2xl border border-neutral-200 dark:border-neutral-800" data-delay="300">
          <iframe title="Lokasi sekretariat karang taruna" src="{{ $setting->map_embed_url }}"
            class="map-frame aspect-[4/3] w-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
      @endif
    </div>
    <div class="lg:col-span-3">
      <div class="reveal rounded-[2rem] border border-neutral-200 p-7 sm:p-10 dark:border-neutral-800">
        <h2 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">Formulir Kontak</h2>
        <p class="mt-2 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">
          Isi semua kolom bertanda * — pengurus akan membalas dalam 1–2 hari kerja.
        </p>

        <form id="contact-form" action="{{ route('kontak.store') }}" method="POST" novalidate class="mt-8 space-y-5">
          @csrf
          <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="pointer-events-none absolute -left-[9999px] size-0 opacity-0">
          <input type="hidden" name="opened_at" value="{{ encrypt(now()->timestamp) }}">

          <div class="grid gap-5 sm:grid-cols-2">
            <div data-field="nama">
              <label for="nama" class="mb-1.5 block text-sm font-medium">Nama Lengkap *</label>
              <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Nama kamu"
                     class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white" />
              <p data-error class="mt-1.5 hidden text-xs text-red-600 dark:text-red-400">{{ $errors->first('nama') }}</p>
            </div>
            <div data-field="email">
              <label for="email" class="mb-1.5 block text-sm font-medium">Email *</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com"
                     class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white" />
              <p data-error class="mt-1.5 hidden text-xs text-red-600 dark:text-red-400">{{ $errors->first('email') }}</p>
            </div>
          </div>

          <div data-field="telepon">
            <label for="telepon" class="mb-1.5 block text-sm font-medium">No. WhatsApp <span class="text-neutral-400">(opsional)</span></label>
            <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="08xx-xxxx-xxxx"
                   class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white" />
          </div>

          <div data-field="topik">
            <label for="topik" class="mb-1.5 block text-sm font-medium">Topik</label>
            <select id="topik" name="topik"
                    class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white">
              <option value="gabung" @selected(old('topik', 'gabung') === 'gabung')">Gabung jadi anggota</option>
              <option value="kerjasama" @selected(old('topik') === 'kerjasama')">Kerja sama / sponsor</option>
              <option value="media" @selected(old('topik') === 'media')">Media &amp; publikasi</option>
              <option value="lainnya" @selected(old('topik') === 'lainnya')">Lainnya</option>
            </select>
          </div>

          <div data-field="pesan">
            <label for="pesan" class="mb-1.5 block text-sm font-medium">Pesan *</label>
            <textarea id="pesan" name="pesan" rows="5" placeholder="Ceritakan keperluanmu…" class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white ">{{ old('pesan') }}</textarea>
            <p data-error class="mt-1.5 hidden text-xs text-red-600 dark:text-red-400">{{ $errors->first('pesan') }}</p>
          </div>

          <button type="submit"
                  class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-neutral-900 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-neutral-700 sm:w-auto dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
            Kirim Pesan
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/></svg>
          </button>

          <div id="form-success" class="hidden rounded-2xl border border-neutral-200 bg-neutral-50 p-4 text-sm dark:border-neutral-800 dark:bg-neutral-900">
            <span class="font-semibold">Terima kasih!</span> Pesan kamu sudah kami terima.
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

@if ($faqs->isNotEmpty())
  <section id="faq" class="border-t border-neutral-200 dark:border-neutral-800">
    <div class="mx-auto max-w-3xl px-4 py-20 sm:px-6">
      <p class="reveal flex items-center justify-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
        <span class="h-px w-8 bg-current"></span>FAQ<span class="h-px w-8 bg-current"></span>
      </p>
      <h2 class="reveal mt-4 text-center font-display text-3xl font-bold tracking-tight sm:text-4xl" data-delay="100">
        Pertanyaan yang sering ditanya.
      </h2>

      <div class="reveal mt-10 divide-y divide-neutral-200 border-y border-neutral-200 dark:divide-neutral-800 dark:border-neutral-800" data-delay="200">
        @foreach ($faqs as $faq)
          <details class="group py-5">
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 [&::-webkit-details-marker]:hidden">
              <span class="font-display text-base font-semibold sm:text-lg">{{ $faq->question }}</span>
              <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-5 shrink-0 text-neutral-400 transition group-open:rotate-45"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            </summary>
            <p class="mt-3 max-w-xl text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">{{ $faq->answer }}</p>
          </details>
        @endforeach
      </div>
    </div>
  </section>
@endif
