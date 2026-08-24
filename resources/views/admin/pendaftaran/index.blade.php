@extends('layouts.admin')

@section('page-title', 'Pendaftaran Anggota')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <x-a.search placeholder="Cari nama / sekolah…" class="order-last w-full sm:order-none sm:w-auto" />

  <div class="min-w-0">
    <h1 class="font-display text-2xl font-bold tracking-tight">Pendaftaran Anggota</h1>
    <p class="mt-1 text-sm text-neutral-500">Calon anggota yang mendaftar lewat halaman Gabung.</p>
  </div>
</div>

@php
    $currentStatus = request('status');
    if (! in_array($currentStatus, ['pending', 'approved', 'rejected'])) {
        $currentStatus = 'all';
    }
@endphp
<div class="mt-6 flex flex-wrap gap-2">
  @foreach ([
      'all' => 'Semua',
      'pending' => 'Menunggu',
      'approved' => 'Diterima',
      'rejected' => 'Ditolak',
  ] as $key => $label)
    <a href="{{ route('admin.pendaftarans.index', array_filter(['status' => $key !== 'all' ? $key : null, 'q' => request('q')])) }}"
       class="filter-btn {{ $currentStatus === $key ? 'is-active' : '' }}">{{ $label }} <span class="opacity-60">{{ $statusCounts[$key] }}</span></a>
  @endforeach
</div>

<div class="mt-4 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-neutral-200 text-xs uppercase tracking-wider text-neutral-400">
      <tr>
        <th class="px-5 py-3.5 font-semibold">Nama</th>
        <th class="hidden px-5 py-3.5 font-semibold md:table-cell">Sekolah / Kampus</th>
        <th class="px-5 py-3.5 font-semibold">Divisi</th>
        <th class="hidden px-5 py-3.5 font-semibold lg:table-cell">Motivasi</th>
        <th class="px-5 py-3.5 font-semibold">Status</th>
        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-neutral-100">
      @forelse ($applications as $application)
        <tr class="transition hover:bg-neutral-50">
          <td class="max-w-[10rem] px-5 py-3.5">
            <p class="font-medium">{{ $application->name }}</p>
            <a href="https://wa.me/{{ preg_replace('/\D/', '', $application->phone) }}" target="_blank" rel="noopener"
               class="text-xs text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">{{ $application->phone }}</a>
          </td>
          <td class="hidden max-w-[12rem] px-5 py-3.5 md:table-cell">{{ $application->school ?: '—' }}</td>
          <td class="px-5 py-3.5">{{ $application->category?->name ?? '—' }}</td>
          <td class="hidden max-w-xs px-5 py-3.5 lg:table-cell"><span title="{{ $application->motivation }}">{{ Str::limit($application->motivation, 70) ?: '—' }}</span></td>
          <td class="px-5 py-3.5">
            <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide
                {{ $application->status === 'pending' ? 'bg-neutral-900 text-white' : '' }}
                {{ $application->status === 'approved' ? 'bg-green-100 text-green-800' : '' }}
                {{ $application->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                {{ ['pending' => 'Menunggu', 'approved' => 'Diterima', 'rejected' => 'Ditolak'][$application->status] }}
            </span>
          </td>
          <td class="px-5 py-3.5">
            <div class="flex items-center justify-end gap-2">
              @if ($application->isPending())
                <form action="{{ route('admin.pendaftarans.approve', $application) }}" method="POST">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="rounded-full border border-neutral-300 px-3.5 py-1.5 text-xs font-semibold transition hover:border-neutral-900">Terima</button>
                </form>
                <form action="{{ route('admin.pendaftarans.reject', $application) }}" method="POST" onsubmit="return confirm('Tolak pendaftaran ini?')">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="rounded-full px-3.5 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">Tolak</button>
                </form>
              @else
                <form action="{{ route('admin.pendaftarans.approve', $application) }}" method="POST" title="{{ $application->status === 'approved' ? 'Sudah diterima' : 'Terima kembali' }}">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="text-xs font-medium underline-offset-4 hover:underline {{ $application->status === 'approved' ? 'pointer-events-none opacity-30' : '' }}">Terima</button>
                </form>
              @endif
              <form action="{{ route('admin.pendaftarans.destroy', $application) }}" method="POST" onsubmit="return confirm('Hapus pendaftaran ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-xs font-medium text-neutral-400 underline-offset-4 hover:text-red-600 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="6" class="px-5 py-10 text-center text-neutral-400">Belum ada pendaftar.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $applications->links() }}
@endsection
