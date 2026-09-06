@extends('layouts.app')

@section('title', $post->title . ' | ' . $setting->site_name)
@section('description', Str::limit($post->excerpt ?: strip_tags($post->content), 155))
@section('og-type', 'article')
@php
    $ogImageDims = null;
    if ($post->image && ! str_starts_with($post->image, 'http')) {
        $localPath = public_path('storage/' . $post->image);
        if (is_file($localPath)) {
            $ogImageDims = @getimagesize($localPath);
        }
    }
@endphp
@if ($post->image)
    @section('og-image', $post->image_url)
    @if ($ogImageDims)
        @section('og-image-width', $ogImageDims[0])
        @section('og-image-height', $ogImageDims[1])
    @endif
@endif

@php
    $articleJsonLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Article',
        'headline' => Str::limit($post->title, 110),
        'description' => Str::limit($post->excerpt ?: strip_tags($post->content), 200),
        'image' => $post->image ? [$post->image_url] : null,
        'datePublished' => $post->published_at->toIso8601String(),
        'dateModified' => $post->updated_at->toIso8601String(),
        'inLanguage' => 'id-ID',
        'mainEntityOfPage' => url()->current(),
        'author' => [
            '@type' => 'Person',
            'name' => $post->author?->name ?? $setting->site_name,
        ],
        'publisher' => ['@id' => url('/') . '#organization'],
    ], fn ($v) => $v !== null);

    $breadcrumbJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => route('blog')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $post->title],
        ],
    ];
@endphp

@section('head')
    <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}" />
    <meta property="article:modified_time" content="{{ $post->updated_at->toIso8601String() }}" />
    <script type="application/ld+json">{!! json_encode($articleJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <script type="application/ld+json">{!! json_encode($breadcrumbJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endsection

<section class="relative overflow-hidden pb-12 pt-32 sm:pt-40">
  <div class="bg-grid mask-fade pointer-events-none absolute inset-0" aria-hidden="true"></div>
  <div class="relative mx-auto max-w-6xl px-4 sm:px-6">
    <p class="reveal text-xs font-medium uppercase tracking-[0.22em] text-neutral-400">
      <a href="{{ route('home') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Beranda</a>
      <span class="mx-2">/</span><a href="{{ route('blog') }}" class="transition hover:text-neutral-900 dark:hover:text-white">Blog</a>
      <span class="mx-2">/</span>{{ Str::limit($post->title, 24) }}
    </p>
    <div class="reveal mt-5 flex flex-wrap items-center gap-3" data-delay="50">
      @if ($post->category)
        <span class="rounded-full border border-neutral-200 px-3.5 py-1.5 text-xs font-semibold uppercase tracking-wider text-neutral-500 dark:border-neutral-700 dark:text-neutral-400">{{ $post->category->name }}</span>
      @endif
      <time datetime="{{ $post->published_at->toDateString() }}" class="text-xs font-medium text-neutral-400">
        {{ $post->published_at->locale('id')->translatedFormat('d F Y') }}
      </time>
      <span class="text-xs font-medium text-neutral-400">&bull; {{ $post->reading_time }} menit baca</span>
    </div>
    <h1 class="reveal mt-4 max-w-3xl font-display text-3xl font-bold leading-[1.15] tracking-tight sm:text-5xl" data-delay="100">
      {{ $post->title }}
    </h1>
    @if ($post->author?->name)
      <div class="reveal mt-6 flex items-center gap-3" data-delay="150">
        <span class="grid size-10 place-items-center rounded-full bg-neutral-900 text-sm font-bold text-white dark:bg-white dark:text-neutral-900">{{ mb_substr($post->author->name, 0, 1) }}</span>
        <div>
          <p class="text-sm font-semibold">{{ $post->author->name }}</p>
          <p class="text-xs text-neutral-400">Penulis</p>
        </div>
      </div>
    @endif
  </div>
</section>

@if ($post->image)
  <section class="mx-auto max-w-6xl px-4 sm:px-6">
    <img src="{{ $post->image_url }}" alt="{{ $post->title }}"
         class="reveal aspect-video w-full rounded-[2rem] border border-neutral-200 object-cover grayscale transition duration-700 hover:grayscale-0 dark:border-neutral-800" />
  </section>
@endif

<article class="mx-auto max-w-3xl px-4 py-14 sm:px-6 lg:py-20">
  <div class="reveal prose-article text-lg leading-relaxed text-neutral-600 dark:text-neutral-300">
    {!! $post->content !!}
  </div>

  <div class="reveal mt-12 flex flex-wrap items-center justify-between gap-4 border-t border-neutral-200 pt-8 dark:border-neutral-800">
    <div class="flex flex-wrap items-center gap-3">
      <a href="{{ route('blog') }}" class="inline-flex items-center gap-2 rounded-full border border-neutral-300 px-7 py-3.5 text-sm font-semibold transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">
        &larr; Semua Artikel
      </a>
      <a href="{{ route('kontak') }}#form-kontak" class="hidden sm:inline-flex items-center gap-2 rounded-full bg-neutral-900 px-7 py-3.5 text-sm font-semibold text-white transition hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">
        Diskusikan Artikel Ini
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12l-7.5 7.5M21 12H3"/></svg>
      </a>
    </div>
    <div class="flex flex-wrap items-center gap-2">
      <span class="text-xs font-semibold uppercase tracking-wider text-neutral-400">Bagikan</span>
      @php
        $shareUrl = urlencode(url('/blog/' . $post->slug));
        $shareText = urlencode(Str::limit($post->title, 80));
      @endphp
      <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" title="Bagikan ke WhatsApp"
         class="grid size-10 place-items-center rounded-full border border-neutral-300 transition hover:border-emerald-500 hover:text-emerald-600 dark:border-neutral-700">
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="size-4"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
      </a>
      <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" title="Bagikan ke Facebook"
         class="grid size-10 place-items-center rounded-full border border-neutral-300 transition hover:border-blue-600 hover:text-blue-600 dark:border-neutral-700">
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="size-4"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
      </a>
      <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener" title="Bagikan ke X"
         class="grid size-10 place-items-center rounded-full border border-neutral-300 transition hover:border-neutral-900 hover:text-neutral-900 dark:border-neutral-700 dark:hover:border-white dark:hover:text-white">
        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 24 24" class="size-4"><path d="M18.901 1.153h3.68l-8.04 9.19L24 22.846h-7.406l-5.8-7.584-6.638 7.584H.474l8.6-9.83L0 1.154h7.594l5.243 6.932ZM17.61 20.644h2.039L6.486 3.24H4.298Z"/></svg>
      </a>
      <button type="button" data-copy-link="{{ url('/blog/' . $post->slug) }}" title="Salin tautan"
         class="group relative grid size-10 place-items-center rounded-full border border-neutral-300 transition hover:border-neutral-900 dark:border-neutral-700 dark:hover:border-white">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244"/></svg>
        <span data-copy-toast class="pointer-events-none absolute -top-9 left-1/2 -translate-x-1/2 whitespace-nowrap rounded-full bg-neutral-900 px-3 py-1 text-[10px] font-bold text-white opacity-0 transition group-hover:opacity-100">Salin link</span>
      </button>
    </div>
  </div>
</article>

<section id="komentar" class="mx-auto max-w-3xl scroll-mt-24 px-4 pb-16 sm:px-6">
  @if (session('comment_pending'))
    <div class="mb-8 rounded-2xl border border-emerald-300 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
      Komentar kamu terkirim dan akan tampil setelah disetujui pengurus.
    </div>
  @endif

  <h2 class="font-display text-2xl font-bold tracking-tight">
    Komentar <span class="text-neutral-400">({{ $commentCount }})</span>
  </h2>

  <div class="mt-6 space-y-5">
    @forelse ($comments as $comment)
      <article class="rounded-2xl border border-neutral-200 p-5 dark:border-neutral-800">
        <div class="flex items-start justify-between gap-3">
          <div class="flex items-center gap-3">
            <span class="grid size-9 shrink-0 place-items-center rounded-full bg-neutral-100 text-sm font-bold uppercase text-neutral-500 dark:bg-neutral-900">{{ mb_substr($comment->name, 0, 1) }}</span>
            <div>
              <p class="text-sm font-semibold">{{ $comment->name }}</p>
              <p class="text-xs text-neutral-400">{{ $comment->created_at->locale('id')->translatedFormat('d F Y, H.i') }}</p>
            </div>
          </div>
          <details class="relative group/reply">
            <summary class="cursor-pointer list-none rounded-full px-3 py-1.5 text-xs font-semibold text-neutral-400 transition hover:text-neutral-900 dark:hover:text-white">Balas</summary>
            <form method="POST" action="{{ route('blog.comments.store', $post->slug) }}" class="absolute right-0 z-10 mt-2 w-80 max-w-[calc(100vw-3rem)] rounded-2xl border border-neutral-200 bg-white p-4 shadow-xl dark:border-neutral-700 dark:bg-neutral-900">
              @csrf
              <input type="hidden" name="parent_id" value="{{ $comment->id }}">
              <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="pointer-events-none absolute -left-[9999px] size-0 opacity-0">
              <input type="hidden" name="opened_at" value="{{ encrypt(now()->timestamp) }}">
              <input type="text" name="name" placeholder="Nama kamu *" required maxlength="100"
                     class="w-full rounded-xl border border-neutral-300 bg-transparent px-3 py-2 text-sm outline-none focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white" />
              @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
              <textarea name="body" rows="3" required maxlength="1000" placeholder="Balas komentar {{ $comment->name }}..."
                        class="mt-2 w-full resize-y rounded-xl border border-neutral-300 bg-transparent px-3 py-2 text-sm outline-none focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white"></textarea>
              @error('body')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
              <button type="submit" class="mt-2 w-full rounded-full bg-neutral-900 px-4 py-2 text-xs font-bold text-white transition hover:bg-neutral-700 dark:bg-white dark:text-neutral-900">Kirim Balasan</button>
            </form>
          </details>
        </div>
        <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-neutral-600 dark:text-neutral-300">{{ $comment->body }}</p>

        @if ($comment->replies->isNotEmpty())
          <div class="ml-4 space-y-4 border-l-2 border-neutral-100 pl-5 pt-4 dark:border-neutral-800">
            @foreach ($comment->replies as $reply)
              <article>
                <div class="flex items-center gap-3">
                  <span class="grid size-7 shrink-0 place-items-center rounded-full bg-neutral-100 text-xs font-bold uppercase text-neutral-500 dark:bg-neutral-900">{{ mb_substr($reply->name, 0, 1) }}</span>
                  <div>
                    <p class="text-sm font-semibold">{{ $reply->name }}</p>
                    <p class="text-xs text-neutral-400">{{ $reply->created_at->locale('id')->translatedFormat('d F Y, H.i') }}</p>
                  </div>
                </div>
                <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-neutral-600 dark:text-neutral-300">{{ $reply->body }}</p>
              </article>
            @endforeach
          </div>
        @endif
      </article>
    @empty
      <p class="rounded-2xl border border-dashed border-neutral-300 px-5 py-8 text-center text-sm text-neutral-400 dark:border-neutral-700">
        Belum ada komentar. Jadilah yang pertama!
      </p>
    @endforelse
  </div>

  <form method="POST" action="{{ route('blog.comments.store', $post->slug) }}" class="mt-10 rounded-2xl border border-neutral-200 p-6 dark:border-neutral-800">
    @csrf
    <input type="text" name="website" value="" tabindex="-1" autocomplete="off" aria-hidden="true" class="pointer-events-none absolute -left-[9999px] size-0 opacity-0">
    <input type="hidden" name="opened_at" value="{{ encrypt(now()->timestamp) }}">
    <h3 class="font-display text-lg font-semibold">Tulis Komentar</h3>
    <div class="mt-4 space-y-3">
      <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kamu *" maxlength="100"
             class="w-full rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white {{ $errors->has('name') ? 'border-red-400' : '' }}">
      @error('name')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
      <textarea name="body" rows="4" maxlength="1000" placeholder="Tulis komentar yang membangun... *"
                class="w-full resize-y rounded-xl border border-neutral-300 bg-transparent px-4 py-3 text-sm outline-none transition focus:border-neutral-900 dark:border-neutral-700 dark:focus:border-white {{ $errors->has('body') ? 'border-red-400' : '' }}">{{ old('body') }}</textarea>
      @error('body')<p class="text-xs text-red-500">{{ $message }}</p>@enderror
    </div>
    <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
      <p class="text-xs text-neutral-400">Komentar dimoderasi — tampil setelah disetujui pengurus.</p>
      <button type="submit" class="rounded-full bg-neutral-900 px-6 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700 dark:bg-white dark:text-neutral-900 dark:hover:bg-neutral-200">Kirim Komentar</button>
    </div>
  </form>
</section>

@if ($related->isNotEmpty())
  <section class="border-t border-neutral-200 dark:border-neutral-800">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:py-20">
      <p class="reveal flex items-center gap-3 text-xs font-semibold uppercase tracking-[0.22em] text-neutral-400">
        <span class="h-px w-8 bg-current"></span>Artikel Lainnya
      </p>
      <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($related as $item)
          <a href="{{ route('blog.show', $item->slug) }}" class="group overflow-hidden rounded-3xl border border-neutral-200 transition duration-300 hover:-translate-y-1.5 hover:border-neutral-900 dark:border-neutral-800 dark:hover:border-neutral-500">
            @if ($item->image)
              <div class="overflow-hidden">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" loading="lazy"
                     class="aspect-video w-full object-cover grayscale transition duration-500 group-hover:scale-105 group-hover:grayscale-0" />
              </div>
            @endif
            <div class="p-6">
              <h3 class="font-display text-lg font-semibold leading-snug">{{ $item->title }}</h3>
              <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-neutral-500 dark:text-neutral-400">{{ $item->excerpt ?: Str::limit(strip_tags($item->content), 120) }}</p>
            </div>
          </a>
        @endforeach
      </div>
    </div>
  </section>
@endif
