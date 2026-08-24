@extends('layouts.admin')

@php
    $terbit = $letter->exists && $letter->status === 'terbit';
    $jenisOptions = collect(\App\Models\Letter::TYPES)->mapWithKeys(fn ($item, $key) => [$key => $item['label']])->all();
@endphp

@section('page-title', $letter->exists ? 'Edit Surat' : 'Tulis Surat')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.surat.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Arsip Surat</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $letter->exists ? 'Edit' : 'Tulis' }}</span>
</div>

<form method="POST" action="{{ $letter->exists ? route('admin.surat.update', $letter) : route('admin.surat.store') }}"
      class="grid gap-6 lg:grid-cols-[1fr_340px]">
  @csrf
  @if ($letter->exists) @method('PUT') @endif

  <div class="space-y-5 rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
    @if ($terbit)
      <div class="rounded-xl bg-emerald-50 px-4 py-3 text-xs leading-relaxed text-emerald-800">
        Surat sudah terbit dengan nomor <strong class="font-mono">{{ $letter->number }}</strong>. Jenis surat dan tanggal tidak dapat diubah lagi.
      </div>
    @endif

    <x-a.input name="subject" label="Perihal" :value="$letter->subject" placeholder="Undangan Rapat Persiapan Lomba Kreativitas" required />

    <div>
      <label for="body" class="mb-1.5 block text-sm font-medium">Isi Surat <span class="text-red-500">*</span></label>
      <textarea id="body" name="body" rows="14" class="richtext w-full rounded-xl border border-neutral-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-neutral-900 {{ ($errors->has('body')) ? 'border-red-400' : '' }}"
                placeholder="Bersama ini kami mengundang Bapak/Ibu untuk hadir pada…">{{ old('body', $letter->body) }}</textarea>
      <p class="mt-1 text-xs text-neutral-400">Isi surat saja — tanpa "Dengan hormat," karena salam pembuka dicetak otomatis.</p>
      @error('body')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
    </div>

    <div>
      <label class="flex cursor-pointer items-center gap-2 text-sm">
        <input type="hidden" name="with_closing" value="0" />
        <input type="checkbox" name="with_closing" value="1" class="accent-neutral-900"
               @checked((bool) old('with_closing', $letter->with_closing ?? true)) />
        Tampilkan paragraf penutup otomatis
      </label>
      <p class="mt-1 text-xs text-neutral-400">"Demikian surat ini kami sampaikan…" — matikan untuk SK / Surat Tugas.</p>
    </div>

    <div class="rounded-xl border border-dashed border-neutral-300 p-4 text-xs leading-relaxed text-neutral-500">
      <p><strong>Struktur yang akan tercetak:</strong></p>
      <p class="mt-1">Kop surat → Nomor/Lampiran/Perihal/Tanggal → Tujuan → Isi (dari editor) → Penutup &amp; tanda tangan penanda tangan → Tembusan.</p>
    </div>
  </div>

  <div class="space-y-5 self-start rounded-2xl border border-neutral-200 bg-white p-6">
    <x-a.select name="type" label="Jenis Surat" :options="$jenisOptions" :selected="old('type', $letter->type ?? 'umum')" :disabled="$terbit" hint="Menentukan kode nomor surat (UND, MOH, SK…)." />

    <x-a.textarea name="recipient_name" label="Tujuan / Nama Penerima" rows="2" :value="$letter->recipient_name" placeholder="Ketua RW 01" hint="Bisa lebih dari satu — pisahkan dengan koma atau baris baru." required />

    <x-a.textarea name="recipient_detail" label="Alamat/Jabatan Tujuan (opsional)" rows="2" :value="$letter->recipient_detail" placeholder="Jl. Contoh No. 1, Wukirsari" />

    <x-a.input name="lampiran" label="Lampiran (opsional)" :value="$letter->lampiran" placeholder="1 (satu) bendel proposal" hint="Tercetak '-' bila dikosongkan." />

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
      <x-a.input name="letter_date" label="Tanggal Surat" type="date" :value="old('letter_date', optional($letter->letter_date)->toDateString())" :disabled="$terbit" />
      <x-a.input name="place" label="Tempat (opsional)" :value="$letter->place" placeholder="Sleman" />
    </div>

    <fieldset>
      <legend class="mb-1.5 block text-sm font-medium">Penanda Tangan <span class="font-normal text-neutral-400">(maks. 2)</span></legend>
      <div class="max-h-44 space-y-1 overflow-y-auto rounded-xl border border-neutral-300 p-3">
        @forelse ($members as $member)
          <label class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-1.5 text-sm transition hover:bg-neutral-100">
            <input type="checkbox" name="signers[]" value="{{ $member->id }}" class="accent-neutral-900"
                   @checked(in_array($member->id, (array) old('signers', $letter->signers ?? []))) />
            <span>{{ $member->name }}</span>
            <span class="ml-auto text-xs text-neutral-400">{{ $member->role }}</span>
          </label>
        @empty
          <p class="px-2 py-1 text-xs text-neutral-400">Belum ada data pengurus. Tambahkan di menu Pengurus.</p>
        @endforelse
      </div>
      @error('signers')<p class="mt-1 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
    </fieldset>

    <x-a.textarea name="cc" label="Tembusan (opsional)" rows="2" :value="$letter->cc" hint="Pisahkan dengan koma atau baris baru." />

    <div class="flex flex-wrap items-center gap-3 pt-1">
      <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
      @if ($letter->exists)
        <a href="{{ route('admin.surat.print', $letter) }}" target="_blank" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Cetak</a>
        <a href="{{ route('admin.surat.pdf', $letter) }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Unduh PDF</a>
      @endif
      <a href="{{ route('admin.surat.index') }}" class="text-sm text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">Batal</a>
    </div>
  </div>
</form>
@endsection
