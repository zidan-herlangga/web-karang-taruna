@extends('layouts.admin')

@section('page-title', $loan->exists ? 'Edit Peminjaman Barang' : 'Catat Peminjaman Barang')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.peminjaman.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Peminjaman Barang</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $loan->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $loan->exists ? route('admin.peminjaman.update', $loan) : route('admin.peminjaman.store') }}"
      class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($loan->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.input name="borrower_name" label="Nama Peminjam" :value="$loan->borrower_name" placeholder="cth: Budi Santoso" required />
    <div class="grid gap-5 sm:grid-cols-[1fr_8rem]">
      <x-a.input name="item_name" label="Nama Barang" :value="$loan->item_name" placeholder="cth: Sound system, tenda, proyektor" required />
      <x-a.input name="quantity" label="Jumlah" type="number" min="1" :value="$loan->exists ? $loan->quantity : old('quantity', 1)" required />
    </div>
    <x-a.input name="purpose" label="Keperluan (opsional)" :value="$loan->purpose" placeholder="cth: Acara 17 Agustus di lapangan" />
    <div class="grid gap-5 sm:grid-cols-2">
      <x-a.input name="loan_date" label="Tanggal Pinjam" type="date" :value="$loan->exists ? $loan->loan_date->format('Y-m-d') : old('loan_date', now()->format('Y-m-d'))" required />
      <x-a.input name="return_due_date" label="Rencana Kembali (opsional)" type="date" :value="$loan->exists && $loan->return_due_date ? $loan->return_due_date->format('Y-m-d') : old('return_due_date')" />
    </div>
    @if ($loan->exists && $loan->returned_at)
      <x-a.input name="returned_at" label="Tanggal Kembali" type="date" :value="$loan->returned_at->format('Y-m-d')" />
    @else
      <input type="hidden" name="returned_at" value="{{ old('returned_at') }}" />
    @endif
    <x-a.textarea name="note" label="Keterangan (opsional)" :value="$loan->note" placeholder="Kondisi barang, atau catatan lain" />
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.peminjaman.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection