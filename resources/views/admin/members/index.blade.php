@extends('layouts.admin')

@section('page-title', 'Pengurus')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <x-a.search placeholder="Cari nama / jabatan�" class="order-last w-full sm:order-none sm:w-auto" />

  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Pengurus</h1>
    <p class="mt-1 text-sm text-neutral-500">Struktur kepengurusan di halaman Tentang.</p>
  </div>
  <a href="{{ route('admin.pengurus.create') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">Tambah Pengurus</a>
</div>

<div class="mt-6 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-neutral-200 text-xs uppercase tracking-wider text-neutral-400">
      <tr>
        <th class="px-5 py-3.5 font-semibold">Nama</th>
        <th class="px-5 py-3.5 font-semibold">Jabatan</th>
        <th class="px-5 py-3.5 font-semibold">Pembina/Ketua?</th>
        <th class="px-5 py-3.5 font-semibold">Urutan</th>
        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-neutral-100">
      @forelse ($members as $member)
        <tr class="transition hover:bg-neutral-50">
          <td class="px-5 py-3.5 font-medium">{{ $member->name }}</td>
          <td class="px-5 py-3.5">{{ $member->role }}</td>
          <td class="px-5 py-3.5">{{ $member->is_leader ? 'Ya' : '—' }}</td>
          <td class="px-5 py-3.5 tabular">{{ $member->sort_order }}</td>
          <td class="px-5 py-3.5">
            <div class="flex items-center justify-end gap-3">
              <a href="{{ route('admin.pengurus.edit', $member) }}" class="font-medium underline-offset-4 hover:underline">Edit</a>
              <form action="{{ route('admin.pengurus.destroy', $member) }}" method="POST" onsubmit="return confirm('Hapus pengurus ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="font-medium text-red-600 hover:underline">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
      @empty
        <tr><td colspan="5" class="px-5 py-10 text-center text-neutral-400">Belum ada data.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>

{{ $members->links() }}
</div>
@endsection
