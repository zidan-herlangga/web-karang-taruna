@extends('layouts.app')

@section('title', 'Gabung Jadi Anggota | ' . $setting->site_name)
@section('description', 'Bergabung bersama ' . $setting->site_name . ' — isi formulir pendaftaran anggota dan pilih divisi yang paling menarik buatmu.')

<section class="relative overflow-hidden pb-12 pt-32 sm:pt-40">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
    <p class="reveal text-xs font-medium uppercase tracking-[0.22em] text-neutral-400">
      <a href="{{ route('home') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Beranda</a>
      <span class="mx-2">/</span>Gabung
    </p>
    <h1 class="reveal mt-5 max-w-3xl font-display text-4xl font-bold leading-[1.08] tracking-tight sm:text-6xl" data-delay="100">
      Punya waktu luang &amp; niat baik? <em class="font-accent font-normal italic">Kamu cocok.</em>
    </h1>
    <p class="reveal mt-6 max-w-2xl leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
      Tidak perlu jago, cukup mau belajar dan hadir. Isi formulir ini — pengurus akan
      menghubungi WhatsApp kamu untuk info kegiatan terdekat.
    </p>
  </div>
</section>

<section id="form-gabung" class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:py-20">
    <div class="reveal rounded-[2rem] border border-neutral-200 p-7 sm:p-10 dark:border-neutral-800">
      <h2 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">Formulir Pendaftaran</h2>
      <p class="mt-2 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">
        Semua kolom bertanda * wajib diisi. Data kamu hanya dipakai internal karang taruna.
      </p>

      @if (session('success'))
        <div class="mt-8 rounded-2xl border border-green-300 bg-green-50 p-5 text-sm leading-relaxed text-green-800 dark:border-green-800 dark:bg-green-950/40 dark:text-green-300">
          <span class="font-semibold">{{ session('success') }}</span>
        </div>
      @endif

      <form action="{{ route('gabung.store') }}" method="POST" class="mt-8 space-y-5">
        @csrf
        <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="pointer-events-none absolute -left-[9999px] size-0 opacity-0">
        <input type="hidden" name="opened_at" value="{{ encrypt(now()->timestamp) }}">

        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label for="nama" class="mb-1.5 block text-sm font-medium">Nama Lengkap *</label>
            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Nama kamu"
                   class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 {{ $errors->has('nama') ? 'border-red-500' : '' }} dark:border-neutral-700 dark:focus:border-white" />
            @error('nama')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="sekolah" class="mb-1.5 block text-sm font-medium">Sekolah / Kampus / Instansi</label>
            <input type="text" id="sekolah" name="sekolah" value="{{ old('sekolah') }}" placeholder="SMA Negeri 1 Sukamaju"
                   class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white" />
          </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
          <div>
            <label for="telepon" class="mb-1.5 block text-sm font-medium">No. WhatsApp *</label>
            <input type="tel" id="telepon" name="telepon" value="{{ old('telepon') }}" placeholder="08xx-xxxx-xxxx"
                   class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 {{ $errors->has('telepon') ? 'border-red-500' : '' }} dark:border-neutral-700 dark:focus:border-white" />
            @error('telepon')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
          </div>
          <div>
            <label for="category_id" class="mb-1.5 block text-sm font-medium">Divisi yang Diminati</label>
            <select id="category_id" name="category_id"
                    class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white">
              <option value="">Belum tahu — minta rekomendasi</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div>
          <label for="pesan" class="mb-1.5 block text-sm font-medium">Ceritakan Sedikit Tentang Dirimu *</label>
          <textarea id="pesan" name="pesan" rows="5" placeholder="Contoh: Saya suka desain grafis dan ingin membantu dokumentasi kegiatan…"
                    class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 {{ $errors->has('pesan') ? 'border-red-500' : '' }} dark:border-neutral-700 dark:focus:border-white">{{ old('pesan') }}</textarea>
          @error('pesan')<p class="mt-1.5 text-xs text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
        </div>

        <button type="submit"
                class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-neutral-900 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-neutral-700 sm:w-auto dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
          Kirim Pendaftaran
          <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/></svg>
        </button>
      </form>
    </div>
  </div>
</section>

<section class="mx-auto max-w-6xl px-4 pb-24 sm:px-6">
  <div class="reveal relative overflow-hidden rounded-[2.5rem] bg-neutral-900 px-6 py-14 text-center text-white sm:px-16 dark:bg-white dark:text-neutral-900">
    <div class="bg-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
    <div class="relative">
      <h2 class="mx-auto max-w-xl font-display text-2xl font-bold tracking-tight sm:text-3xl">
        Ada pertanyaan dulu sebelum gabung?
      </h2>
      <p class="mx-auto mt-4 max-w-md text-sm leading-relaxed opacity-60">
        Santai saja — kirim pertanyaan lewat halaman kontak, kami jawab kok.
      </p>
      <a href="{{ route('kontak') }}" class="mt-7 inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 text-sm font-semibold text-neutral-900 transition hover:bg-neutral-200 dark:bg-neutral-900 dark:text-white dark:hover:bg-neutral-800">
        Hubungi Kami
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
      </a>
    </div>
  </div>
</section>
