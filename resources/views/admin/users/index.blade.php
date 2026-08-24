@extends('layouts.admin')

@section('page-title', 'Kelola Akun')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight sm:text-3xl">Kelola Akun</h1>
    <p class="mt-1 text-sm text-neutral-500">Atur siapa saja yang bisa masuk panel admin beserta role-nya.</p>
  </div>
  <a href="{{ route('admin.akun-pengguna.create') }}" class="inline-flex shrink-0 items-center gap-2 rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
    Tambah Akun
  </a>
</div>

<div class="mt-8 overflow-x-auto rounded-2xl border border-neutral-200 bg-white">
  <table class="w-full min-w-[640px] text-sm">
    <thead>
      <tr class="border-b border-neutral-200 text-left text-xs uppercase tracking-wider text-neutral-400">
        <th class="px-5 py-3.5 font-semibold">Nama</th>
        <th class="px-5 py-3.5 font-semibold">Email</th>
        <th class="px-5 py-3.5 font-semibold">Role</th>
        <th class="px-5 py-3.5 font-semibold">Dibuat</th>
        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($users as $account)
        <tr class="border-b border-neutral-100 last:border-0 hover:bg-neutral-50">
          <td class="px-5 py-3.5">
            <span class="font-medium">{{ $account->name }}</span>
            @if ($account->is(auth()->user()))
              <span class="ml-2 rounded-full bg-neutral-100 px-2 py-0.5 text-[10px] font-bold uppercase text-neutral-500">Anda</span>
            @endif
          </td>
          <td class="px-5 py-3.5 text-neutral-500">{{ $account->email }}</td>
          <td class="px-5 py-3.5">
            <span class="rounded-full px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide {{ $account->isSuperAdmin() ? 'bg-neutral-900 text-white' : 'bg-neutral-100 text-neutral-600' }}">{{ $account->roleLabel() }}</span>
          </td>
          <td class="whitespace-nowrap px-5 py-3.5 text-neutral-400">{{ $account->created_at?->locale('id')->translatedFormat('d M Y') ?? '—' }}</td>
          <td class="px-5 py-3.5">
            <div class="flex justify-end gap-2 text-xs font-semibold">
              <a href="{{ route('admin.akun-pengguna.edit', $account) }}" class="rounded-lg border border-neutral-200 px-3 py-1.5 transition hover:border-neutral-900">Edit</a>
              @unless ($account->is(auth()->user()))
                <form method="POST" action="{{ route('admin.akun-pengguna.destroy', $account) }}" onsubmit="return confirm('Hapus akun {{ $account->name }}?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="rounded-lg border border-neutral-200 px-3 py-1.5 text-red-500 transition hover:border-red-400">Hapus</button>
                </form>
              @endunless
            </div>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table>
</div>

<div class="mt-4">{{ $users->links() }}</div>

<div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
  @foreach ([
    ['Super Admin', 'Akses penuh: semua menu, pengaturan situs, dan kelola akun.'],
    ['Sekretaris', 'Arsip surat, agenda, data pengurus, pendaftaran, dan pesan masuk.'],
    ['Dokumentasi', 'Konten publik: artikel, galeri, program, kategori, statistik, FAQ & testimoni.'],
    ['Bendahara', 'Mencatat pemasukan & pengeluaran pada buku kas.'],
  ] as [$roleName, $roleDesc])
    <div class="rounded-2xl border border-neutral-200 bg-white p-5">
      <p class="font-display text-sm font-bold">{{ $roleName }}</p>
      <p class="mt-1.5 text-xs leading-relaxed text-neutral-500">{{ $roleDesc }}</p>
    </div>
  @endforeach
</div>
@endsection
