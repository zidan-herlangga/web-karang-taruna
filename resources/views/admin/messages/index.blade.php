@extends('layouts.admin')

@section('page-title', 'Pesan Masuk')

@section('content')
<div class="mb-6 flex items-start justify-between gap-4">
  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Pesan Masuk</h1>
    <p class="mt-1 text-sm text-neutral-500">Dikirim lewat formulir kontak di halaman publik.</p>
  </div>
  <x-a.search placeholder="Cari nama/email/isi?" class="order-last w-full sm:order-none sm:w-auto" />
</div>

<div class="overflow-hidden rounded-2xl border border-neutral-200 bg-white">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-neutral-200 text-xs uppercase tracking-wider text-neutral-400">
      <tr>
        <th class="px-5 py-3.5 font-semibold">Status</th>
        <th class="px-5 py-3.5 font-semibold">Nama</th>
        <th class="px-5 py-3.5 font-semibold">Topik</th>
        <th class="hidden px-5 py-3.5 font-semibold md:table-cell">Isi</th>
        <th class="px-5 py-3.5 font-semibold">Waktu</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-neutral-100">
      @forelse ($messages as $message)
        <tr class="cursor-pointer transition hover:bg-neutral-50 {{ $message->isRead() ? 'text-neutral-400' : '' }}">
          <td class="px-5 py-3.5">
            <a href="{{ route('admin.messages.show', $message) }}">
              @unless ($message->isRead())
                <span class="inline-flex items-center gap-1.5 rounded-full bg-neutral-900 px-2.5 py-1 text-[10px] font-bold uppercase text-white">Baru</span>
              @else
                <span class="text-xs">dibaca</span>
              @endunless
            </a>
          </td>
          <td class="px-5 py-3.5"><a href="{{ route('admin.messages.show', $message) }}" class="font-medium {{ $message->isRead() ? '' : 'text-neutral-900' }}">{{ $message->name }}</a></td>
          <td class="px-5 py-3.5">@php $topicLabels = ['gabung' => 'Gabung', 'kerjasama' => 'Kerja sama', 'media' => 'Media', 'lainnya' => 'Lainnya']; @endphp {{ $topicLabels[$message->topic] ?? 'Lainnya' }}</td>
          <td class="hidden max-w-xs px-5 py-3.5 md:table-cell"><a href="{{ route('admin.messages.show', $message) }}">{{ Str::limit($message->message, 60) }}</a></td>
          <td class="whitespace-nowrap px-5 py-3.5 text-xs">{{ $message->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-5 py-10 text-center text-neutral-400">Belum ada pesan masuk.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $messages->links() }}
@endsection
