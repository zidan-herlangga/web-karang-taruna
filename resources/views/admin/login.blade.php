<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin - {{ $site->site_name }}</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-neutral-100 px-4 font-sans text-neutral-900 antialiased">

<main class="w-full max-w-sm">
  <div class="mb-8 text-center">
    <span class="mx-auto grid size-12 place-items-center rounded-2xl bg-neutral-900 font-display text-base font-bold text-white">TM</span>
    <h1 class="mt-4 font-display text-2xl font-bold tracking-tight">Masuk ke Admin Panel</h1>
    <p class="mt-1.5 text-sm text-neutral-500">{{ $site->site_name }}</p>
  </div>

  <div class="rounded-[2rem] border border-neutral-200 bg-white p-7 shadow-xl shadow-neutral-200/60 sm:p-8">
    @if ($errors->any())
      <div class="mb-5 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
        {{ $errors->first() }}
      </div>
    @endif

    <form method="POST" action="{{ route('admin.login.attempt') }}" class="space-y-5">
      @csrf
      <div>
        <label for="email" class="mb-1.5 block text-sm font-medium">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
               class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900 {{ $errors->has('email') ? 'border-red-400' : '' }}" />
      </div>
      <div>
        <label for="password" class="mb-1.5 block text-sm font-medium">Password</label>
        <input type="password" id="password" name="password" required autocomplete="current-password"
               class="w-full rounded-xl border border-neutral-300 bg-white px-4 py-2.5 text-sm outline-none transition focus:border-neutral-900" />
      </div>
      <label class="flex items-center gap-2.5 text-sm text-neutral-600">
        <input type="checkbox" name="remember" class="size-4 rounded border-neutral-300 accent-neutral-900" />
        Ingat saya
      </label>
      <button type="submit"
              class="w-full rounded-full bg-neutral-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-neutral-700">
        Masuk
      </button>
    </form>
  </div>
  </div>

  <p class="mt-6 text-center text-xs text-neutral-400">
    <a href="{{ route('home') }}" class="underline-offset-4 hover:underline">&larr; Kembali ke situs publik</a>
  </p>
</main>
</body>
</html>
