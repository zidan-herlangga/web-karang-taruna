@extends('layouts.app')

@section('title', 'Tentang Kami | ' . $setting->site_name)
@section('description', 'Mengenal lebih dekat ' . $setting->site_name . ': sejarah, visi misi, nilai, dan susunan pengurus organisasi kepemudaan Desa Sukamaju.')

{{-- Hero --}}
<section class="relative overflow-hidden pb-14 pt-36 sm:pb-20 sm:pt-44">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
    <p class="reveal text-xs font-medium uppercase tracking-[0.22em] text-neutral-400">
      <a href="{{ route('home') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Beranda</a>
      <span class="mx-2">/</span>Tentang Kami
    </p>
    <h1 class="reveal mt-7 max-w-3xl font-display text-[2.75rem] font-bold leading-[1.05] tracking-[-0.02em] sm:text-6xl" data-delay="100">
      Dari lapangan kosong, tumbuh sebuah <em class="font-accent font-normal italic">gerakan.</em>
    </h1>
    <p class="reveal mt-7 max-w-2xl text-base leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
      Sejak {{ $setting->est_year }}, {{ $setting->site_name }} tumbuh bersama generasi muda Desa Sukamaju —
      dari sekadar anak-anak yang main bola di lapangan, menjadi organisasi yang berprestasi
      hingga tingkat provinsi.
    </p>
  </div>
</section>

{{-- History --}}
<section id="sejarah" class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto grid max-w-6xl gap-14 px-4 py-24 sm:px-6 lg:grid-cols-2 lg:gap-20 lg:py-32">
    <div class="lg:sticky lg:top-28 lg:self-start">
      <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
        <span class="h-px w-8 bg-current"></span>(01) — Sejarah
      </p>
      <h2 class="reveal mt-5 max-w-lg font-display text-3xl font-bold tracking-[-0.015em] sm:text-4xl lg:text-[2.75rem]" data-delay="100">
        Hampir tiga dekade berkarya tanpa henti.
      </h2>
      <p class="reveal mt-6 leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
        Perjalanan kami bukan cerita instan. Setiap tahun meninggalkan jejak — kegiatan,
        prestasi, dan generasi yang tumbuh bersama organisasi ini.
      </p>
      <div class="reveal mt-8 overflow-hidden rounded-[2rem] border border-neutral-200 dark:border-neutral-800" data-delay="300">
        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?q=80&w=1000&auto=format&fit=crop"
             alt="Diskusi tim karang taruna" loading="lazy"
             class="aspect-[16/10] w-full object-cover grayscale transition duration-500 hover:grayscale-0" />
      </div>
    </div>

    <ol class="relative space-y-12 border-l border-neutral-200 pl-8 sm:pl-10 dark:border-neutral-800">
      @foreach ([
        ['1998', 'Awal mula di lapangan desa', 'Lima belas pemuda sepakat membentuk wadah agar kegiatan remaja desa lebih terarah. Nama "Tunas Muda" dipilih sebagai doa agar generasi desa terus tumbuh.'],
        ['2004', 'Sanggar seni dibuka untuk umum', 'Latihan tari jaipong dan musik mulai rutin digelar di balai desa, menjadi cikal bakai Sanggar Seni Tunas yang aktif sampai sekarang.'],
        ['2011', 'Juara II LKK Tingkat Kabupaten', 'Prestasi pertama di ajang Lomba Karang Taruna kabupaten membuka jalan kami ke kompetisi tingkat yang lebih tinggi.'],
        ['2018', 'Kelas Belajar Gratis dimulai', 'Menjawab kebutuhan anak-anak desa, bimbel gratis digelar tiap akhir pekan. Alumninya kini banyak yang kembali jadi relawan pengajar.'],
        ['2023', 'Karang Taruna Teladan Provinsi', 'Juara II seleksi karang taruna teladan tingkat provinsi — bukti bahwa gerakan kecil dari kampung bisa dinilai setara di panggung besar.'],
      ] as [$year, $milestoneTitle, $milestoneText])
        <li class="reveal relative">
          <span class="absolute -left-10 top-1 size-[18px] rounded-full border-[5px] border-white bg-neutral-900 sm:-left-12 dark:border-neutral-950 dark:bg-white"></span>
          <p class="font-display text-sm font-bold tracking-[0.2em] text-neutral-400">{{ $year }}</p>
          <h3 class="mt-2 font-display text-lg font-semibold">{{ $milestoneTitle }}</h3>
          <p class="mt-2.5 max-w-md text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">{{ $milestoneText }}</p>
        </li>
      @endforeach
    </ol>
  </div>
</section>

{{-- Visi Misi --}}
<section id="visi" class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto max-w-6xl px-4 py-24 sm:px-6 sm:py-32">
    <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
      <span class="h-px w-8 bg-current"></span>(02) — Visi &amp; Misi
    </p>
    <div class="mt-10 grid gap-6 lg:grid-cols-5">
      <div class="reveal relative overflow-hidden rounded-[1.75rem] bg-neutral-900 p-8 sm:p-10 lg:col-span-2 dark:bg-white dark:text-neutral-900">
        <div class="bg-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
        <div class="relative">
          <h3 class="font-display text-sm font-bold uppercase tracking-[0.22em] opacity-60">Visi</h3>
          <p class="mt-6 font-display text-2xl font-semibold leading-snug sm:text-3xl">
            Menjadi wadah pembinaan generasi muda yang berkarakter, berdaya saing,
            dan berkontribusi nyata bagi desa.
          </p>
        </div>
      </div>

      <div class="reveal rounded-[1.75rem] border border-neutral-200 p-8 sm:p-10 lg:col-span-3 dark:border-neutral-800" data-delay="150">
        <h3 class="font-display text-sm font-bold uppercase tracking-[0.22em] text-neutral-400">Misi</h3>
        <ol class="mt-6 space-y-5">
          @foreach ([
            'Menyelenggarakan pembinaan kepemudaan berbasis minat dan bakat anggota.',
            'Mengembangkan potensi ekonomi kreatif dan digital literacy anak muda desa.',
            'Menjalin solidaritas melalui aksi sosial, keagamaan, dan pelestarian budaya.',
            'Menjadi mitra strategis pemerintah desa dalam pembangunan masyarakat.',
          ] as $index => $misi)
            <li class="flex gap-4">
              <span class="font-display text-xl font-bold text-neutral-300 dark:text-neutral-700">{{ sprintf('%02d', $index + 1) }}.</span>
              <p class="text-sm leading-relaxed text-neutral-600 dark:text-neutral-300">{{ $misi }}</p>
            </li>
          @endforeach
        </ol>
      </div>
    </div>

    {{-- Values --}}
    <div class="mt-16 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <div class="reveal rounded-[1.75rem] border border-neutral-200 p-7 transition duration-300 hover:-translate-y-1.5 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-7"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z"/></svg>
        <h4 class="mt-4 font-display text-lg font-semibold">Solidaritas</h4>
        <p class="mt-2 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">Satu untuk kampung, kampung untuk satu sama lain.</p>
      </div>
      <div class="reveal rounded-[1.75rem] border border-neutral-200 p-7 transition duration-300 hover:-translate-y-1.5 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500" data-delay="100">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-7"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z"/></svg>
        <h4 class="mt-4 font-display text-lg font-semibold">Kreativitas</h4>
        <p class="mt-2 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">Ide baru selalu lebih utama daripada "yang biasa".</p>
      </div>
      <div class="reveal rounded-[1.75rem] border border-neutral-200 p-7 transition duration-300 hover:-translate-y-1.5 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500" data-delay="200">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-7"><path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/></svg>
        <h4 class="mt-4 font-display text-lg font-semibold">Kontribusi</h4>
        <p class="mt-2 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">Bergerak bukan untuk diri sendiri, tapi untuk warga.</p>
      </div>
      <div class="reveal rounded-[1.75rem] border border-neutral-200 p-7 transition duration-300 hover:-translate-y-1.5 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500" data-delay="300">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-7"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172M9.497 14.25a7.454 7.454 0 0 0 .981-3.172M5.25 4.236c-.982.143-1.954.317-2.916.52A6.003 6.003 0 0 0 7.73 9.728M5.25 4.236V4.5c0 2.108.966 3.99 2.48 5.228M5.25 4.236V2.721C7.456 2.41 9.71 2.25 12 2.25c2.291 0 4.545.16 6.75.47v1.516M7.73 9.728a6.726 6.726 0 0 0 2.748 1.35m8.272-6.842V4.5c0 2.108-.966 3.99-2.48 5.228m2.48-5.492a46.32 46.32 0 0 1 2.916.52 6.003 6.003 0 0 1-5.395 4.972m0 0a6.726 6.726 0 0 1-2.749 1.35m0 0a6.772 6.772 0 0 1-3.044 0"/></svg>
        <h4 class="mt-4 font-display text-lg font-semibold">Profesionalisme</h4>
        <p class="mt-2 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">Organisasi kampung pun dikelola dengan serius.</p>
      </div>
    </div>
  </div>
</section>

{{-- Pengurus --}}
<section id="pengurus" class="border-t border-neutral-200 dark:border-neutral-800">
  <div class="mx-auto max-w-6xl px-4 py-24 sm:px-6 sm:py-32">
    <div class="max-w-2xl">
      <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
        <span class="h-px w-8 bg-current"></span>(03) — Kepengurusan
      </p>
      <h2 class="reveal mt-5 font-display text-3xl font-bold tracking-[-0.015em] sm:text-4xl lg:text-[2.75rem]" data-delay="100">
        Orang-orang di balik layar.
      </h2>
      <p class="reveal mt-6 leading-relaxed text-neutral-500 dark:text-neutral-400" data-delay="200">
        Masa bakti 2023–2026, dipilih secara demokratis melalui musyawarah besar
        anggota yang digelar setiap tiga tahun.
      </p>
    </div>

    <div class="mt-12 grid grid-cols-2 gap-5 md:grid-cols-4">
      @foreach ($members as $index => $member)
        <div class="reveal group rounded-[1.75rem] border border-neutral-200 p-7 text-center transition duration-300 hover:-translate-y-1.5 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500" @if ($index % 4 !== 0) data-delay="{{ ($index % 4) * 100 }}" @endif>
          @if ($member->image)
            <img src="{{ $member->image_url }}" alt="{{ $member->name }}" class="mx-auto size-16 rounded-full object-cover" />
          @else
            <span class="mx-auto grid size-16 place-items-center rounded-full font-display text-lg font-bold transition {{ $member->is_leader ? 'bg-neutral-900 text-white dark:bg-white dark:text-neutral-900' : 'bg-neutral-100 group-hover:bg-neutral-900 group-hover:text-white dark:bg-neutral-900 dark:group-hover:bg-white dark:group-hover:text-neutral-900' }}">{{ $member->initials }}</span>
          @endif
          <h4 class="mt-4 font-display text-base font-semibold">{{ $member->name }}</h4>
          <p class="mt-1 text-xs uppercase tracking-wider text-neutral-400">{{ $member->role }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
