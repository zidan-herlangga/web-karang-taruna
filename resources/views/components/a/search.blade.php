@props(['placeholder' => 'Cari…'])
<form method="GET" action="{{ request()->url() }}" {{ $attributes }}>
  <div class="relative">
    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"
         class="pointer-events-none absolute left-3.5 top-1/2 size-4 -translate-y-1/2 text-neutral-400"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder }}"
           class="w-full rounded-full border border-neutral-300 bg-white py-2.5 pl-10 pr-4 text-sm outline-none transition focus:border-neutral-900 sm:w-64" />
  </div>
</form>
