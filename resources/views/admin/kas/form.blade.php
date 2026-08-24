@extends('layouts.admin')

@section('page-title', $transaction->exists ? 'Edit Transaksi Kas' : 'Catat Transaksi Kas')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.kas.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Buku Kas</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $transaction->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $transaction->exists ? route('admin.kas.update', $transaction) : route('admin.kas.store') }}"
      class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($transaction->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.select name="type" label="Jenis Transaksi"
                :options="['masuk' => 'Masuk (pemasukan)', 'keluar' => 'Keluar (pengeluaran)']"
                :selected="$transaction->type ?? old('type', 'masuk')" />
    <x-a.input name="amount" label="Nominal (Rp)" type="number" min="1" step="any"
               :value="$transaction->exists ? (float) $transaction->amount : old('amount')"
               placeholder="cth: 250000" required />
    <x-a.input name="description" label="Keterangan" :value="$transaction->description" placeholder="cth: Donasi warga kegiatan 17-an" required />
    <x-a.input name="reference" label="Referensi (opsional)" :value="$transaction->reference" placeholder="No. kwitansi / sumber dana" />
    <x-a.input name="transaction_date" label="Tanggal" type="date" :value="$transaction->exists ? $transaction->transaction_date->format('Y-m-d') : old('transaction_date', now()->format('Y-m-d'))" required />
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.kas.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
