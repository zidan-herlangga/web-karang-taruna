@extends('layouts.admin')

@section('page-title', 'Kategori')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
  <x-a.search placeholder="Cari nama / slug kategori…" class="order-last w-full sm:order-none sm:w-auto" />

  <div>
    <h1 class="font-display text-2xl font-bold tracking-tight">Kategori</h1>
    <p class="mt-1 text-sm text-neutral-500">Divisi kerja untuk program &amp; filter galeri.</p>
  </div>
  <a href="{{ route('admin.kategori.create') }}" class="rounded-full bg-neutral-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-700">Tambah Kategori</a>
</div>

<div class="mt-6 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
  <table class="w-full text-left text-sm">
    <thead class="border-b border-neutral-200 text-xs uppercase tracking-wider text-neutral-400">
      <tr>
        <th class="px-5 py-3.5 font-semibold">Nama</th>
        <th class="px-5 py-3.5 font-semibold">Slug</th>
        <th class="px-5 py-3.5 font-semibold">Program</th>
        <th class="px-5 py-3.5 font-semibold">Galeri</th>
        <th class="px-5 py-3.5 text-right font-semibold">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y divide-neutral-100">
      @forelse ($categories as $category)
        <tr class="transition hover:bg-neutral-50">
          <td class="px-5 py-3.5 font-medium">{{ $category->name }}</td>
          <td class="px-5 py-3.5"><code class="rounded bg-neutral-100 px-2 py-0.5 text-xs">{{ $category->slug }}</code></td>
          <td class="px-5 py-3.5 tabular">{{ $category->programs_count }}</td>
          <td class="px-5 py-3.5 tabular">{{ $category->galleries_count }}</td>
          <td class="px-5 py-3.5">
            <div class="flex items-center justify-end gap-3">
              <a href="{{ route('admin.kategori.edit', $category) }}" class="font-medium underline-offset-4 hover:underline">Edit</a>
              <form action="{{ route('admin.kategori.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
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

{{ $categories->links() }}
</div>
@endsection
