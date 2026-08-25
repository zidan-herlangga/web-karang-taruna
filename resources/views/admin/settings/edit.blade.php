@extends('layouts.admin')

@section('page-title', 'Pengaturan Situs')

@section('content')
<div class="mb-6">
  <h1 class="font-display text-2xl font-bold tracking-tight">Pengaturan Situs</h1>
  <p class="mt-1 text-sm text-neutral-500">Teks dan kontak yang tampil di halaman publik.</p>
</div>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="space-y-6">
  @csrf
  @method('PUT')

  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <h2 class="font-display text-lg font-semibold">Identitas</h2>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
      <x-a.input name="site_name" label="Nama Situs" :value="$setting->site_name" required />
      <x-a.input name="tagline" label="Tagline" :value="$setting->tagline" placeholder="Wadah Generasi Muda Desa Sukamaju" />
      <x-a.input name="est_year" label="Tahun Berdiri" type="number" :value="$setting->est_year" hint="Dipakai di badge hero &amp; hitungan usia organisasi." />
      <div>
        <p class="mb-1.5 block text-sm font-medium">Favicon (ikon tab browser)</p>
        @if ($setting->favicon)
          <img src="{{ asset('storage/' . $setting->favicon) }}" alt="Favicon saat ini" class="mb-2 h-6 w-6 rounded border border-neutral-200 object-contain" />
          <label class="mb-3 flex items-center gap-2 text-xs text-neutral-500">
            <input type="checkbox" name="remove_favicon" value="1" class="accent-neutral-900" /> Hapus favicon
          </label>
        @endif
        <input type="file" name="favicon_file" accept="image/*"
               class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-neutral-900 file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white" />
        <p class="mt-1 text-xs text-neutral-400">PNG/WebP, minimal 32×32 px, maks 1 MB. Kosongkan untuk pakai default.</p>
        @error('favicon_file')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
      </div>
    </div>
  </div>

  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <h2 class="font-display text-lg font-semibold">Hero Beranda</h2>
    <div class="mt-5 space-y-5">
      <x-a.textarea name="hero_title" label="Judul Hero" rows="2" :value="$setting->hero_title" hint="Bungkus kata dengan *tanda bintang* untuk membuatnya miring elegan." />
      <x-a.textarea name="hero_subtitle" label="Sub-judul Hero" rows="3" :value="$setting->hero_subtitle" />
    </div>
  </div>

  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <h2 class="font-display text-lg font-semibold">Sekilas Tentang</h2>
    <div class="mt-5 space-y-5">
      <x-a.input name="about_title" label="Judul Bagian Tentang" :value="$setting->about_title" />
      <x-a.textarea name="about_text" label="Paragraf Tentang" rows="4" :value="$setting->about_text" hint="Juga dipakai sebagai deskripsi singkat di footer." />
    </div>
  </div>

  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <h2 class="font-display text-lg font-semibold">Kontak &amp; Sekretariat</h2>
    <div class="mt-5 grid gap-5 sm:grid-cols-2">
      <div class="sm:col-span-2">
        <x-a.input name="address" label="Alamat" :value="$setting->address" />
      </div>
      <x-a.input name="email" label="Email" type="email" :value="$setting->email" />
      <x-a.input name="phone" label="Telepon / WhatsApp" :value="$setting->phone" />
      <div class="sm:col-span-2">
        <x-a.input name="map_embed_url" label="URL Google Maps Embed" :value="$setting->map_embed_url" hint="Ambil dari Google Maps: Share â†’ Embed a map â†’ salin atribut src." />
      </div>
    </div>
  </div>

  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <h2 class="font-display text-lg font-semibold">Kop Surat &amp; Logo</h2>
    <p class="mt-1 text-sm text-neutral-500">Dipakai di surat resmi. Jika kop unggah sendiri terisi, kop otomatis tidak digunakan.</p>
    <div class="mt-5 grid gap-6 sm:grid-cols-2">
      <x-a.select name="paper_size" label="Ukuran Kertas Surat" :options="\App\Models\Setting::paperSizeOptions()" :selected="$setting->paper_size ?? 'a4'" hint="Sesuaikan dengan kertas yang dipakai saat mencetak. F4 paling umum untuk surat dinas." />
      <div>
        <p class="mb-1.5 block text-sm font-medium">Margin Kertas Surat <span class="font-normal text-neutral-400">(cm)</span></p>
        <div class="grid grid-cols-4 gap-3">
          @foreach (['margin_top' => 'Atas', 'margin_right' => 'Kanan', 'margin_bottom' => 'Bawah', 'margin_left' => 'Kiri'] as $field => $label)
            <div>
              <label for="{{ $field }}" class="mb-1 block text-xs text-neutral-500">{{ $label }}</label>
              <input type="number" id="{{ $field }}" name="{{ $field }}" min="0.5" max="5" step="0.01"
                     value="{{ old($field, $setting->{$field} ?? 2.54) }}"
                     class="w-full rounded-xl border border-neutral-300 bg-white px-3 py-2.5 text-sm outline-none transition focus:border-neutral-900 {{ $errors->has($field) ? 'border-red-400' : '' }}" />
              @error($field)<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
            </div>
          @endforeach
        </div>
        <p class="mt-1 text-xs text-neutral-400">Default Microsoft Word: 2,54 cm (1 inci) di semua sisi. Untuk surat dinas, kiri boleh dibuat 3 cm.</p>
      </div>
      <x-a.select name="letter_font" label="Font Surat" :options="['times' => 'Times New Roman (serif, standar)', 'arial' => 'Arial (sans-serif)']" :selected="$setting->letter_font ?? 'times'" hint="Dipakai untuk seluruh isi surat saat dicetak." />
      <div>
        <p class="mb-1.5 block text-sm font-medium">Gambar Kop Surat</p>
        @if ($setting->letterhead)
          <img src="{{ asset('storage/' . $setting->letterhead) }}" alt="Kop saat ini" class="mb-3 w-full rounded-xl border border-neutral-200 object-contain" />
          <label class="mb-3 flex items-center gap-2 text-xs text-neutral-500">
            <input type="checkbox" name="remove_letterhead" value="1" class="accent-neutral-900" /> Hapus dan kembali ke kop otomatis
          </label>
        @endif
        <input type="file" name="letterhead_file" accept="image/*"
               class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-neutral-900 file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white" />
        <p class="mt-1 text-xs text-neutral-400">PNG/JPG/WebP lebar Â±1654px (A4 @ 144dpi), maks 6 MB. Disarankan sudah memuat garis kop.</p>
        @error('letterhead_file')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
      </div>
      <div>
        <p class="mb-1.5 block text-sm font-medium">Logo (opsional)</p>
        @if ($setting->logo)
          <img src="{{ asset('storage/' . $setting->logo) }}" alt="Logo saat ini" class="mb-3 h-20 w-20 rounded-xl border border-neutral-200 object-contain" />
          <label class="mb-3 flex items-center gap-2 text-xs text-neutral-500">
            <input type="checkbox" name="remove_logo" value="1" class="accent-neutral-900" /> Hapus logo
          </label>
        @endif
        <input type="file" name="logo_file" accept="image/*"
               class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm file:mr-3 file:rounded-full file:border-0 file:bg-neutral-900 file:px-4 file:py-1.5 file:text-xs file:font-semibold file:text-white" />
        <p class="mt-1 text-xs text-neutral-400">Persegi, maks 2 MB. Dipakai di kop otomatis bila kop unggahan kosong.</p>
        @error('logo_file')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
      </div>
    </div>
  </div>

  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <h2 class="font-display text-lg font-semibold">Media Sosial</h2>
    <div class="mt-5 grid gap-5 sm:grid-cols-3">
      <x-a.input name="instagram" label="Instagram" :value="$setting->instagram" placeholder="https://instagram.com/â€¦" />
      <x-a.input name="tiktok" label="TikTok" :value="$setting->tiktok" placeholder="https://tiktok.com/@â€¦" />
      <x-a.input name="youtube" label="YouTube" :value="$setting->youtube" placeholder="https://youtube.com/@â€¦" />
    </div>
  </div>

  <div class="flex justify-end gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">
      Simpan Pengaturan
    </button>
  </div>
</form>
@endsection
