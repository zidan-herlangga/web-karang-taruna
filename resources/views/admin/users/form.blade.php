@extends('layouts.admin')

@section('page-title', $account->exists ? 'Edit Akun' : 'Tambah Akun')

@section('content')
<div class="mb-6 flex items-center gap-3 text-sm">
  <a href="{{ route('admin.akun-pengguna.index') }}" class="text-neutral-400 underline-offset-4 hover:text-neutral-900 hover:underline">&larr; Kelola Akun</a>
  <span class="text-neutral-300">/</span>
  <span class="font-medium">{{ $account->exists ? 'Edit' : 'Tambah' }}</span>
</div>

<form method="POST" action="{{ $account->exists ? route('admin.akun-pengguna.update', $account) : route('admin.akun-pengguna.store') }}"
      class="max-w-xl rounded-2xl border border-neutral-200 bg-white p-6 sm:p-8">
  @csrf
  @if ($account->exists) @method('PUT') @endif

  <div class="space-y-5">
    <x-a.input name="name" label="Nama Lengkap" :value="$account->name" required />
    <x-a.input name="email" label="Email" type="email" :value="$account->email" required />
    <div>
      <label for="role" class="mb-1.5 block text-xs font-semibold uppercase tracking-wider text-neutral-400">Role</label>
      <select name="role" id="role" @disabled($account->is(auth()->user()))
              class="w-full rounded-xl border border-neutral-200 px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900 disabled:cursor-not-allowed disabled:bg-neutral-100">
        @foreach (\App\Models\User::ROLES as $roleValue => $roleLabelText)
          <option value="{{ $roleValue }}" @selected($account->role === $roleValue || old('role') === $roleValue)>{{ $roleLabelText }}</option>
        @endforeach
      </select>
    </div>
    <x-a.input name="password" label="{{ $account->exists ? 'Kata Sandi Baru (kosongkan jika tetap)' : 'Kata Sandi' }}" type="password"
               placeholder="Minimal 8 karakter" minlength="8" />
  </div>

  <div class="mt-8 flex gap-3">
    <button type="submit" class="rounded-full bg-neutral-900 px-7 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">Simpan</button>
    <a href="{{ route('admin.akun-pengguna.index') }}" class="rounded-full border border-neutral-300 px-7 py-3 text-sm font-semibold transition hover:border-neutral-900">Batal</a>
  </div>
</form>
@endsection
