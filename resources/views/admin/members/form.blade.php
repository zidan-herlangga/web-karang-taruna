@extends('layouts.admin')

@section('page-title', $member->exists ? 'Edit Pengurus' : 'Tambah Pengurus')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.pengurus.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Pengurus</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $member->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $member->exists ? route('admin.pengurus.update', $member) : route('admin.pengurus.store') }}"
      class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($member->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.input name="name" label="Nama Lengkap" :value="$member->name" required />
    <x-a.input name="role" label="Jabatan" :value="$member->role" placeholder="Ketua Umum" required />

    <label class="flex items-center gap-3 rounded-xl border border-neutral-300 px-4 py-3 text-sm">
      <input type="checkbox" name="is_leader" value="1" @checked(old('is_leader', $member->is_leader)) class="size-4 accent-neutral-900" />
      Tandai sebagai ketua/pembina (foto profil berwarna gelap)
    </label>

    <x-a.input name="sort_order" label="Urutan Tampil" type="number" :value="$member->sort_order ?? \App\Models\Member::count() + 1" />
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.pengurus.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
