@extends('layouts.admin')

@section('page-title', 'Detail Pesan')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.messages.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Pesan Masuk</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">Detail</span>
</div>

<article class="max-w-2xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  <div class="flex flex-wrap items-start justify-between gap-4 border-b border-neutral-100 pb-5">
    <div>
      <h1 class="font-display text-xl font-bold">{{ $message->name }}</h1>
      <p class="mt-0.5 text-sm text-neutral-500">
        <a href="mailto:{{ $message->email }}" class="underline-offset-4 hover:underline">{{ $message->email }}</a>
        @if ($message->phone) · <a href="https://wa.me/{{ preg_replace('/\D/', '', $message->phone) }}" target="_blank" rel="noopener" class="underline-offset-4 hover:underline">{{ $message->phone }}</a>@endif
      </p>
    </div>
    <div class="text-right text-xs text-neutral-400">
      @php $topicLabels = ['gabung' => 'Gabung', 'kerjasama' => 'Kerja sama', 'media' => 'Media', 'lainnya' => 'Lainnya']; @endphp
      <p class="mb-1"><span class="rounded-full bg-neutral-100 px-2.5 py-1 font-semibold uppercase tracking-wide">{{ $topicLabels[$message->topic] ?? 'Lainnya' }}</span></p>
      <p>{{ $message->created_at->locale('id')->translatedFormat('d F Y, H:i') }}</p>
    </div>
  </div>

  <p class="mt-5 whitespace-pre-line text-sm leading-relaxed">{{ $message->message }}</p>

  <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-neutral-100 pt-5">
    @unless ($message->isRead())
      <form action="{{ route('admin.messages.read', $message) }}" method="POST">
        @csrf
        @method('PATCH')
        <button type="submit" class="rounded-full border border-neutral-300 px-5 py-2.5 text-sm font-semibold transition hover:border-neutral-900">Tandai Sudah Dibaca</button>
      </form>
    @endunless
    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Hapus pesan ini?')">
      @csrf
      @method('DELETE')
      <button type="submit" class="rounded-full px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">Hapus Pesan</button>
    </form>
  </div>
</article>
@endsection
