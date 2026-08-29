@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <div class="min-w-0">
    <h1 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">Selamat datang kembali.</h1>
    <p class="mt-1 text-sm text-neutral-500">Ringkasan isi website hari ini.</p>
  </div>
  @can('akses-pesan')
  <a href="{{ route('admin.messages.index') }}" class="relative inline-flex shrink-0 items-center gap-2 rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">
    Pesan Masuk
    @if ($unreadCount)
      <span class="rounded-full bg-white px-2 py-0.5 text-[10px] font-bold text-neutral-900">{{ $unreadCount }}</span>
    @endif
  </a>
  @endcan
</div>

<div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  @can('akses-pendaftaran')
  <a href="{{ route('admin.pendaftarans.index', ['status' => 'pending']) }}" class="group rounded-2xl border p-6 transition hover:-translate-y-0.5 {{ $pendingApplicationCount ? 'border-neutral-900 bg-neutral-900 text-white' : 'border-neutral-200 bg-white hover:border-neutral-900' }}">
    <p class="text-xs font-semibold uppercase tracking-wider {{ $pendingApplicationCount ? 'text-neutral-300' : 'text-neutral-400' }}">Pendaftar Menunggu</p>
    <p class="mt-3 font-display text-4xl font-bold tabular">{{ $pendingApplicationCount }}</p>
    <p class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold {{ $pendingApplicationCount ? 'text-neutral-300 group-hover:text-white' : 'text-neutral-500 group-hover:text-neutral-900' }} transition">
      @if ($pendingApplicationCount) Perlu ditindak @else Tidak ada antrian @endif
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
    </p>
  </a>
  @endcan
  @can('akses-pesan')
  <a href="{{ route('admin.messages.index') }}" class="group rounded-2xl border border-neutral-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-neutral-900">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Pesan Belum Dibaca</p>
    <p class="mt-3 font-display text-4xl font-bold tabular">{{ $unreadCount }}</p>
    <p class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-neutral-500 transition group-hover:text-neutral-900">
      Kelola
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
    </p>
  </a>
  @endcan
  @can('akses-agenda')
  <a href="{{ route('admin.agenda.index') }}" class="group rounded-2xl border border-neutral-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-neutral-900">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Agenda Mendatang</p>
    <p class="mt-3 font-display text-4xl font-bold tabular">{{ $upcomingAgendaCount }}</p>
    <p class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-neutral-500 transition group-hover:text-neutral-900">
      Kelola
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
    </p>
  </a>
  @endcan
  @can('akses-konten')
  <a href="{{ route('admin.program.index') }}" class="group rounded-2xl border border-neutral-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-neutral-900">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Total Program</p>
    <p class="mt-3 font-display text-4xl font-bold tabular">{{ $programCount }}</p>
    <p class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-neutral-500 transition group-hover:text-neutral-900">
      Kelola
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
    </p>
  </a>
  @endcan
  @can('akses-kas')
  <a href="{{ route('admin.kas.index') }}" class="group rounded-2xl border border-neutral-900 bg-neutral-900 p-6 text-white transition hover:-translate-y-0.5">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Saldo Kas</p>
    <p class="mt-3 font-display text-3xl font-bold tabular">Rp{{ number_format($kasMasuk - $kasKeluar, 0, ',', '.') }}</p>
    <p class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-neutral-300 transition group-hover:text-white">
      Buku Kas
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
    </p>
  </a>
  @endcan
  @can('akses-peminjaman')
  <a href="{{ route('admin.peminjaman.index') }}" class="group rounded-2xl border border-neutral-200 bg-white p-6 transition hover:-translate-y-0.5 hover:border-neutral-900">
    <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Barang Sedang Dipinjam</p>
    <p class="mt-3 font-display text-4xl font-bold tabular {{ $loanOverdue ? 'text-red-500' : '' }}">{{ $loanActive }}</p>
    <p class="mt-3 inline-flex items-center gap-1.5 text-xs font-semibold text-neutral-500 transition group-hover:text-neutral-900">
      @if ($loanOverdue) {{ $loanOverdue }} terlambat dikembalikan @else Tidak ada yang terlambat @endif
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-3.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
    </p>
  </a>
  @endcan
</div>

<div class="mt-8 grid gap-6 lg:grid-cols-2">
  @can('akses-pendaftaran')
  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <div class="flex items-center justify-between gap-3">
      <h2 class="font-display text-lg font-semibold">Pendaftaran Terbaru</h2>
      <a href="{{ route('admin.pendaftarans.index') }}" class="text-xs font-semibold underline-offset-4 hover:underline">Kelola</a>
    </div>
    <ul class="mt-4 divide-y divide-neutral-100">
      @forelse ($recentApplications as $app)
        <li>
          <a href="{{ route('admin.pendaftarans.index', ['status' => $app->status]) }}" class="flex items-center justify-between gap-3 py-3 transition hover:bg-neutral-50">
            <span class="min-w-0">
              <span class="block truncate text-sm font-semibold">{{ $app->name }}</span>
              <span class="block truncate text-xs text-neutral-500">{{ $app->category?->name ?? 'Tanpa kategori' }} — {{ $app->phone }}</span>
            </span>
            <span class="flex shrink-0 flex-col items-end gap-1">
              @if ($app->status === 'approved')
                <span class="rounded-full bg-green-100 px-2 py-0.5 text-[10px] font-bold uppercase text-green-800">Diterima</span>
              @elseif ($app->status === 'rejected')
                <span class="rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-bold uppercase text-red-700">Ditolak</span>
              @else
                <span class="rounded-full bg-neutral-900 px-2 py-0.5 text-[10px] font-bold uppercase text-white">Menunggu</span>
              @endif
              <span class="text-[11px] text-neutral-400">{{ $app->created_at->locale('id')->diffForHumans() }}</span>
            </span>
          </a>
        </li>
      @empty
        <li class="py-6 text-center text-sm text-neutral-400">Belum ada pendaftaran masuk.</li>
      @endforelse
    </ul>
  </div>
  @endcan

  @can('akses-pesan')
  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <div class="flex items-center justify-between gap-3">
      <h2 class="font-display text-lg font-semibold">Pesan Terbaru</h2>
      <a href="{{ route('admin.messages.index') }}" class="text-xs font-semibold underline-offset-4 hover:underline">Lihat semua</a>
    </div>
    <ul class="mt-4 divide-y divide-neutral-100">
      @forelse ($recentMessages as $msg)
        <li>
          <a href="{{ route('admin.messages.show', $msg) }}" class="flex items-start justify-between gap-3 py-3 transition hover:bg-neutral-50">
            <span class="min-w-0">
              <span class="flex items-center gap-2 text-sm font-semibold">
                {{ $msg->name }}
                @unless ($msg->isRead())
                  <span class="size-2 shrink-0 rounded-full bg-neutral-900"></span>
                @endunless
              </span>
              <span class="mt-0.5 block truncate text-xs text-neutral-500">{{ Str::limit($msg->message, 70) }}</span>
            </span>
            <span class="shrink-0 text-[11px] text-neutral-400">{{ $msg->created_at->locale('id')->diffForHumans() }}</span>
          </a>
        </li>
      @empty
        <li class="py-6 text-center text-sm text-neutral-400">Belum ada pesan masuk.</li>
      @endforelse
    </ul>
  </div>
  @endcan

  @can('akses-agenda')
  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <div class="flex items-center justify-between gap-3">
      <h2 class="font-display text-lg font-semibold">Agenda Terdekat</h2>
      <a href="{{ route('admin.agenda.index') }}" class="text-xs font-semibold underline-offset-4 hover:underline">Kelola agenda</a>
    </div>
    <ul class="mt-4 divide-y divide-neutral-100">
      @forelse ($upcomingAgendas as $agenda)
        <li class="flex items-center gap-4 py-3">
          <span class="grid w-11 shrink-0 place-items-center rounded-xl bg-neutral-100 py-1.5 text-center dark:bg-neutral-900">
            <span class="font-display text-base font-bold leading-none">{{ $agenda->event_date->format('d') }}</span>
            <span class="text-[10px] uppercase text-neutral-400">{{ $agenda->event_date->locale('id')->translatedFormat('M') }}</span>
          </span>
          <span class="min-w-0">
            <span class="block truncate text-sm font-medium">{{ $agenda->title }}</span>
            <span class="block text-xs text-neutral-400">{{ $agenda->time_text }}{{ $agenda->location ? ' — ' . $agenda->location : '' }}</span>
          </span>
        </li>
      @empty
        <li class="py-6 text-center text-sm text-neutral-400">Tidak ada agenda mendatang.</li>
      @endforelse
    </ul>
  </div>
  @endcan

  @can('akses-kas')
  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <div class="flex items-center justify-between gap-3">
      <h2 class="font-display text-lg font-semibold">Transaksi Kas Terbaru</h2>
      <a href="{{ route('admin.kas.index') }}" class="text-xs font-semibold underline-offset-4 hover:underline">Buku Kas</a>
    </div>
    <div class="mt-3 flex gap-3 text-xs font-semibold">
      <span class="rounded-full bg-emerald-100 px-3 py-1 text-emerald-700">Masuk: Rp{{ number_format($kasMasuk, 0, ',', '.') }}</span>
      <span class="rounded-full bg-red-100 px-3 py-1 text-red-600">Keluar: Rp{{ number_format($kasKeluar, 0, ',', '.') }}</span>
    </div>
    <ul class="mt-4 divide-y divide-neutral-100">
      @forelse ($recentKas as $trx)
        <li class="flex items-center justify-between gap-3 py-3">
          <span class="min-w-0">
            <span class="block truncate text-sm font-medium">{{ $trx->description }}</span>
            <span class="block text-xs text-neutral-400">{{ $trx->transaction_date->locale('id')->translatedFormat('d M Y') }}{{ $trx->reference ? ' — ' . $trx->reference : '' }}</span>
          </span>
          <span class="shrink-0 text-sm font-bold tabular {{ $trx->type === 'masuk' ? 'text-emerald-600' : 'text-red-500' }}">
            {{ $trx->type === 'masuk' ? '+' : '−' }} Rp{{ number_format((float) $trx->amount, 0, ',', '.') }}
          </span>
        </li>
      @empty
        <li class="py-6 text-center text-sm text-neutral-400">Belum ada transaksi kas.</li>
      @endforelse
    </ul>
  </div>
  @endcan

  @can('akses-peminjaman')
  <div class="rounded-2xl border border-neutral-200 bg-white p-6">
    <div class="flex items-center justify-between gap-3">
      <h2 class="font-display text-lg font-semibold">Peminjaman Terbaru</h2>
      <a href="{{ route('admin.peminjaman.index') }}" class="text-xs font-semibold underline-offset-4 hover:underline">Kelola</a>
    </div>
    <ul class="mt-4 divide-y divide-neutral-100">
      @forelse ($recentLoans as $loan)
        <li class="flex items-center justify-between gap-3 py-3">
          <span class="min-w-0">
            <span class="block truncate text-sm font-medium">{{ $loan->item_name }} <span class="font-normal text-neutral-400">× {{ $loan->quantity }}</span></span>
            <span class="block truncate text-xs text-neutral-400">{{ $loan->borrower_name }} — {{ $loan->loan_date->locale('id')->translatedFormat('d M Y') }}</span>
          </span>
          <span class="shrink-0 text-[10px] font-bold uppercase @if ($loan->isReturned()) text-emerald-600 @elseif ($loan->isOverdue()) text-red-500 @else text-amber-600 @endif">
            {{ $loan->isReturned() ? 'Dikembalikan' : ($loan->isOverdue() ? 'Terlambat' : 'Dipinjam') }}
          </span>
        </li>
      @empty
        <li class="py-6 text-center text-sm text-neutral-400">Belum ada peminjaman barang.</li>
      @endforelse
    </ul>
  </div>
  @endcan

  @can('akses-konten')
  <div class="rounded-2xl border border-neutral-200 bg-white p-6 lg:col-span-2">
    <h2 class="font-display text-lg font-semibold">Ringkasan Konten</h2>
    <div class="mt-4 grid gap-4 sm:grid-cols-4">
      @foreach ([
        ['Kategori', $categoryCount, route('admin.kategori.index')],
        ['Foto Galeri', $galleryCount, route('admin.galeri.index')],
        ['Pengurus', $memberCount, route('admin.pengurus.index')],
        ['FAQ', $faqCount, route('admin.faq.index')],
      ] as [$itemLabel, $itemValue, $itemHref])
        <a href="{{ $itemHref }}" class="rounded-xl border border-neutral-200 p-4 transition hover:border-neutral-900">
          <p class="text-xs font-semibold uppercase tracking-wider text-neutral-400">{{ $itemLabel }}</p>
          <p class="mt-1.5 font-display text-2xl font-bold tabular">{{ $itemValue }}</p>
        </a>
      @endforeach
    </div>
  </div>
  @endcan
</div>
@endsection
