@if (session('success'))
  <div id="flash-toast" role="status"
       class="fixed bottom-6 left-1/2 z-[60] w-[calc(100%-2rem)] max-w-md -translate-x-1/2 rounded-2xl bg-neutral-900 px-5 py-4 text-sm text-white shadow-2xl dark:bg-white dark:text-neutral-900">
    <div class="flex items-start gap-3">
      <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="mt-0.5 size-5 shrink-0"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
      <p>{{ session('success') }}</p>
    </div>
  </div>
@endif

@if (session('error'))
  <div id="flash-toast" role="alert"
       class="fixed bottom-6 left-1/2 z-[60] w-[calc(100%-2rem)] max-w-md -translate-x-1/2 rounded-2xl bg-red-600 px-5 py-4 text-sm text-white shadow-2xl">
    {{ session('error') }}
  </div>
@endif
