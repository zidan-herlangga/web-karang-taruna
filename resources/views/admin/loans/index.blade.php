@extends('layouts.admin')

@section('page-title', 'Peminjaman Barang')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">Peminjaman Barang</h1>
    <p class="mt-1 text-sm text-neutral-500">Catatan peminjaman &amp; pengembalian barang milik organisasi.</p>
  </div>
  <div class="flex shrink-0 items-center gap-2">
    <a href="{{ route('admin.peminjaman.export.pdf', request()->only(['status', 'q'])) }}"
       title="Unduh laporan PDF"
       class="inline-flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-2.5 text-sm font-semibold transition hover:border-neutral-900">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
      PDF
    </a>
    <a href="{{ route('admin.peminjaman.export.xlsx', request()->only(['status', 'q'])) }}"
       title="Unduh laporan Excel"
       class="inline-flex items-center gap-2 rounded-full border border-neutral-300 px-4 py-2.5 text-sm font-semibold transition hover:border-neutral-900">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z"/></svg>
      Excel
    </a>
    <a href="{{ route('admin.peminjaman.create') }}" class="inline-flex items-center gap-2 rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
      Catat Peminjaman
    </a>
  </div>
</div>

<div class="mt-8 grid gap-4 sm:grid-cols-3">
  <a href="{{ route('admin.peminjaman.index', ['status' => 'dipinjam']) }}" class="rounded-2xl border border-neutral-200 bg-white p-6 transition hover:border-neutral-900">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Sedang Dipinjam</p>
    <p class="mt-3 font-display text-3xl font-bold tabular text-neutral-900">{{ $dipinjamCount }}</p>
  </a>
  <a href="{{ route('admin.peminjaman.index', ['status' => 'terlambat']) }}" class="rounded-2xl border border-neutral-200 bg-white p-6 transition hover:border-neutral-900">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Terlambat Dikembalikan</p>
    <p class="mt-3 font-display text-3xl font-bold tabular text-red-500">{{ $terlambatCount }}</p>
  </a>
  <a href="{{ route('admin.peminjaman.index', ['status' => 'dikembalikan']) }}" class="rounded-2xl border border-neutral-200 bg-white p-6 transition hover:border-neutral-900">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Sudah Dikembalikan</p>
    <p class="mt-3 font-display text-3xl font-bold tabular text-emerald-600">{{ $dikembalikanCount }}</p>
  </a>
</div>

<form method="GET" action="{{ route('admin.peminjaman.index') }}" class="mt-8 flex flex-wrap items-center gap-3">
  <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari peminjam / barang..."
         class="w-full max-w-xs rounded-xl border border-neutral-200 px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900" />
  <select name="status" onchange="this.form.submit()"
          class="rounded-xl border border-neutral-200 px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900">
    <option value="">Semua Status</option>
    <option value="dipinjam" @selected(request('status') === 'dipinjam')>Sedang Dipinjam</option>
    <option value="terlambat" @selected(request('status') === 'terlambat')>Terlambat</option>
    <option value="dikembalikan" @selected(request('status') === 'dikembalikan')>Dikembalikan</option>
  </select>
</form>

<div class="mt-6 overflow-x-auto rounded-2xl border border-neutral-200 bg-white">
  <table class="w-full min-w-[880px] text-sm">
    <thead>
      <tr class="border-b border-neutral-200 text-left text-xs uppercase tracking-wider text-neutral-400">
        <th class="px-5 py-3.5 font-semibold">Peminjam</th>
        <th class="px-5 py-3.5 font-semibold">Barang</th>
        <th class="px-5 py-3.5 font-semibold">Tanggal Pinjam</th>
        <th class="px-5 py-3.5 font-semibold">Rencana Kembali</th>
        <th class="px-5 py-3.5 font-semibold">Status</th>
        <th class="px-5 py-3.5 font-semibold">Dicatat Oleh</th>
        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse ($loans as $loan)
        @php $status = $loan->status(); @endphp
        <tr class="border-b border-neutral-100 last:border-0 hover:bg-neutral-50">
          <td class="px-5 py-3.5">
            <span class="block font-medium">{{ $loan->borrower_name }}</span>
            @if ($loan->purpose)
              <span class="block text-xs text-neutral-400">{{ $loan->purpose }}</span>
            @endif
          </td>
          <td class="px-5 py-3.5">
            <span class="block font-medium">{{ $loan->item_name }}</span>
            <span class="block text-xs text-neutral-400">× {{ number_format($loan->quantity, 0, ',', '.') }} unit</span>
          </td>
          <td class="whitespace-nowrap px-5 py-3.5">{{ $loan->loan_date->locale('id')->translatedFormat('d M Y') }}</td>
          <td class="whitespace-nowrap px-5 py-3.5">
            @if ($loan->return_due_date)
              {{ $loan->return_due_date->locale('id')->translatedFormat('d M Y') }}
              @if ($status === \App\Models\Loan::STATUS_TERLAMBAT)
                <span class="block text-xs font-semibold text-red-500">Terlambat {{ now()->startOfDay()->gt($loan->return_due_date) ? now()->startOfDay()->diffInDays($loan->return_due_date) : 0 }} hari</span>
              @endif
            @else
              <span class="text-neutral-400">—</span>
            @endif
          </td>
          <td class="px-5 py-3.5">
            @if ($status === \App\Models\Loan::STATUS_DIKEMBALIKAN)
              <span class="inline-block whitespace-nowrap rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold uppercase text-emerald-700">Dikembalikan</span>
              <span class="block text-xs text-neutral-400">{{ $loan->returned_at->locale('id')->translatedFormat('d M Y') }}</span>
            @elseif ($status === \App\Models\Loan::STATUS_TERLAMBAT)
              <span class="inline-block whitespace-nowrap rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-bold uppercase text-red-600">Terlambat</span>
            @else
              <span class="inline-block whitespace-nowrap rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold uppercase text-amber-700">Dipinjam</span>
            @endif
          </td>
          <td class="px-5 py-3.5 text-neutral-500">{{ $loan->user?->name ?? '—' }}</td>
          <td class="px-5 py-3.5">
            <div class="flex justify-end gap-2 text-xs font-semibold">
              @unless ($loan->isReturned())
                <form method="POST" action="{{ route('admin.peminjaman.return', $loan) }}" onsubmit="return confirm('Tandai barang sudah dikembalikan?')">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-white transition hover:bg-emerald-500">Kembalikan</button>
                </form>
              @else
                <form method="POST" action="{{ route('admin.peminjaman.return', $loan) }}" onsubmit="return confirm('Batalkan status pengembalian?')">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="rounded-lg border border-neutral-200 px-3 py-1.5 text-neutral-500 transition hover:border-neutral-900">Batalkan</button>
                </form>
              @endunless
              <a href="{{ route('admin.peminjaman.edit', $loan) }}" class="rounded-lg border border-neutral-200 px-3 py-1.5 transition hover:border-neutral-900">Edit</a>
              <form method="POST" action="{{ route('admin.peminjaman.destroy', $loan) }}" onsubmit="return confirm('Hapus catatan peminjaman ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg border border-neutral-200 px-3 py-1.5 text-red-500 transition hover:border-red-400">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" class="px-5 py-12 text-center text-sm text-neutral-400">Belum ada catatan peminjaman barang.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $loans->links() }}</div>
@endsection