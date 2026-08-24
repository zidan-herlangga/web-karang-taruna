@extends('layouts.admin')

@section('page-title', $faq->exists ? 'Edit FAQ' : 'Tambah FAQ')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.faq.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; FAQ</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $faq->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $faq->exists ? route('admin.faq.update', $faq) : route('admin.faq.store') }}"
      class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($faq->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.input name="question" label="Pertanyaan" :value="$faq->question" required />
    <x-a.textarea name="answer" label="Jawaban" rows="4" :value="$faq->answer" required />
    <x-a.input name="sort_order" label="Urutan Tampil" type="number" :value="$faq->sort_order ?? \App\Models\Faq::count() + 1" />
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.faq.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
