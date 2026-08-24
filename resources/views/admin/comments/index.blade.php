@extends('layouts.admin')

@section('page-title', 'Komentar')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">Moderasi Komentar</h1>
    <p class="mt-1 text-sm text-neutral-500">Setujui, sembunyikan, atau hapus komentar artikel blog.</p>
  </div>
  <form method="GET" action="{{ route('admin.comments.index') }}">
    <select name="status" onchange="this.form.submit()"
            class="rounded-xl border border-neutral-200 px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900">
      <option value="">Semua Status</option>
      <option value="pending" @selected(request('status') === 'pending')>Menunggu (@php echo \App\Models\Comment::query()->where('status', 'pending')->count(); @endphp)</option>
      <option value="approved" @selected(request('status') === 'approved')>Disetujui</option>
    </select>
  </form>
</div>

<div class="mt-8 space-y-4">
  @forelse ($comments as $comment)
    <div class="rounded-2xl border border-neutral-200 bg-white p-5 {{ $comment->status === 'pending' ? 'border-amber-300' : '' }}">
      <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
          <p class="text-sm font-semibold">
            {{ $comment->name }}
            @if ($comment->parent_id)
              <span class="ml-1 rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-bold uppercase text-neutral-500">Balasan</span>
            @endif
            <span class="ml-1 rounded-full px-2 py-0.5 text-[10px] font-bold uppercase {{ $comment->status === 'approved' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
              {{ $comment->status === 'approved' ? 'Tampil' : 'Menunggu' }}
            </span>
          </p>
          <p class="mt-0.5 text-xs text-neutral-400">{{ $comment->created_at->locale('id')->translatedFormat('d F Y, H.i') }}</p>
        </div>
        <a href="{{ url('/blog/' . ($comment->post?->slug ?? '')) . '#komentar' }}" target="_blank"
           class="max-w-xs truncate text-xs font-medium text-neutral-500 underline-offset-4 hover:underline">
          {{ $comment->post?->title ?? '(artikel terhapus)' }}
        </a>
      </div>

      <p class="mt-3 whitespace-pre-line rounded-xl bg-neutral-50 px-4 py-3 text-sm leading-relaxed text-neutral-600 dark:bg-neutral-900 dark:text-neutral-300">{{ $comment->body }}</p>

      <div class="mt-3 flex flex-wrap gap-2 text-xs font-semibold">
        @if ($comment->status !== 'approved')
          <form method="POST" action="{{ route('admin.comments.approve', $comment) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="rounded-lg border border-emerald-300 px-3.5 py-1.5 text-emerald-700 transition hover:border-emerald-500">Setujui</button>
          </form>
        @else
          <form method="POST" action="{{ route('admin.comments.hide', $comment) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="rounded-lg border border-neutral-200 px-3.5 py-1.5 transition hover:border-neutral-900">Sembunyikan</button>
          </form>
        @endif
        <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="rounded-lg border border-neutral-200 px-3.5 py-1.5 text-red-500 transition hover:border-red-400">Hapus</button>
        </form>
      </div>
    </div>
  @empty
    <p class="rounded-2xl border border-dashed border-neutral-300 px-5 py-12 text-center text-sm text-neutral-400 dark:border-neutral-700">Belum ada komentar masuk.</p>
  @endforelse
</div>

<div class="mt-6">{{ $comments->links() }}</div>
@endsection
