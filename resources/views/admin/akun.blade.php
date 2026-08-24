@extends('layouts.admin')

@section('page-title', 'Akun Saya')

@section('content')
<div class="mb-6">
  <h1 class="font-display text-2xl font-bold tracking-tight">Akun Saya</h1>
  <p class="mt-1 text-sm text-neutral-500">Perbarui profil atau ganti password login.</p>
</div>

<form method="POST" action="{{ route('admin.akun.update') }}" class="max-w-xl space-y-6">
  @csrf
  @method('PUT')

  <div class="rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
    <h2 class="font-display text-lg font-semibold">Profil</h2>
    <div class="mt-5 space-y-5">
      <x-a.input name="name" label="Nama" :value="$user->name" required />
      <x-a.input name="email" label="Email" type="email" :value="$user->email" required hint="Dipakai untuk login." />
    </div>
  </div>

  <div class="rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
    <h2 class="font-display text-lg font-semibold">Ganti Password</h2>
    <p class="mt-1 text-xs text-neutral-400">Kosongkan jika tidak ingin mengganti password.</p>
    <div class="mt-5 space-y-5">
      <x-a.input name="current_password" label="Password Saat Ini" type="password" autocomplete="current-password" />
      <x-a.input name="new_password" label="Password Baru" type="password" autocomplete="new-password" hint="Minimal 8 karakter." />
      <x-a.input name="new_password_confirmation" label="Ulangi Password Baru" type="password" autocomplete="new-password" />
    </div>
  </div>

  <div class="flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">
      Simpan Perubahan
    </button>
  </div>
</form>
@endsection
