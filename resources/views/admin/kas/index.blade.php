@extends('layouts.admin')

@section('page-title', 'Buku Kas')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">Buku Kas</h1>
    <p class="mt-1 text-sm text-neutral-500">Catatan pemasukan &amp; pengeluaran kas organisasi.</p>
  </div>
  <div class="flex shrink-0 items-center gap-2">
    <a href="{{ route('admin.kas.export.pdf', request()->only(['type', 'q'])) }}"
       title="Unduh laporan PDF"
       class="inline-flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-2.5 text-sm font-semibold transition hover:border-neutral-900">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
      PDF
    </a>
    <a href="{{ route('admin.kas.export.xlsx', request()->only(['type', 'q'])) }}"
       title="Unduh laporan Excel"
       class="inline-flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-2.5 text-sm font-semibold transition hover:border-neutral-900">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z"/></svg>
      Excel
    </a>
    <a href="{{ route('admin.kas.create') }}" class="inline-flex items-center gap-2 rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      Catat Transaksi
    </a>
  </div>
</div>

<div class="mt-8 grid gap-4 sm:grid-cols-3">
  <div class="rounded-2xl border border-neutral-900 bg-neutral-900 p-6 text-white">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Saldo Saat Ini</p>
    <p class="mt-3 font-display text-3xl font-bold tabular">Rp{{ number_format($totalMasuk - $totalKeluar, 0, ',', '.') }}</p>
  </div>
  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Total Masuk</p>
    <p class="mt-3 font-display text-3xl font-bold tabular text-emerald-600">Rp{{ number_format($totalMasuk, 0, ',', '.') }}</p>
  </div>
  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Total Keluar</p>
    <p class="mt-3 font-display text-3xl font-bold tabular text-red-500">Rp{{ number_format($totalKeluar, 0, ',', '.') }}</p>
  </div>
</div>

<form method="GET" action="{{ route('admin.kas.index') }}" class="mt-8 flex flex-wrap items-center gap-3">
  <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari keterangan / referensi..."
         class="w-full max-w-xs rounded-xl border border-neutral-200 px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900" />
  <select name="type" onchange="this.form.submit()"
          class="rounded-xl border border-neutral-200 px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900">
    <option value="">Semua Jenis</option>
    <option value="masuk" @selected(request('type') === 'masuk')>Masuk</option>
    <option value="keluar" @selected(request('type') === 'keluar')>Keluar</option>
  </select>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-neutral-200 bg-white">
  <table class="w-full min-w-[720px] text-sm">
    <thead>
      <tr class="border-b border-neutral-200 text-left text-xs uppercase tracking-wider text-neutral-400">
        <th class="px-5 py-3.5 font-semibold">Tanggal</th>
        <th class="px-5 py-3.5 font-semibold">Keterangan</th>
        <th class="px-5 py-3.5 font-semibold">Dicatat Oleh</th>
        <th class="px-5 py-3.5 text-right font-semibold">Nominal</th>
        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($transactions as $trx)
        <tr class="border-b border-neutral-100 last:border-0 hover:bg-neutral-50">
          <td class="whitespace-nowrap px-5 py-3.5">{{ $trx->transaction_date->locale('id')->translatedFormat('d M Y') }}</td>
          <td class="px-5 py-3.5">
            <span class="block font-medium">{{ $trx->description }}</span>
            @if ($trx->reference)
              <span class="block text-xs text-neutral-400">{{ $trx->reference }}</span>
            @endif
            <span class="mt-1 inline-block rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ $trx->type === 'masuk' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-600' }}">{{ ucfirst($trx->type) }}</span>
          </td>
          <td class="px-5 py-3.5 text-neutral-500">{{ $trx->user?->name ?? '—' }}</td>
          <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold tabular {{ $trx->type === 'masuk' ? 'text-emerald-600' : 'text-red-500' }}">
            {{ $trx->type === 'masuk' ? '+' : '−' }} Rp{{ number_format((float) $trx->amount, 0, ',', '.') }}
          </td>
          <td class="px-5 py-3.5">
            <div class="flex justify-end gap-2 text-xs font-semibold">
              <a href="{{ route('admin.kas.edit', $trx) }}" class="rounded-lg border border-neutral-200 px-3 py-1.5 transition hover:border-neutral-900">Edit</a>
              <form method="POST" action="{{ route('admin.kas.destroy', $trx) }}" onsubmit="return confirm('Hapus transaksi ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg border border-neutral-200 px-3 py-1.5 text-red-500 transition hover:border-red-400">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-neutral-400">Belum ada transaksi tercatat.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $transactions->links() }}</div>
@endsection
