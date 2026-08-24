<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="{{ asset("Picture1.png") }}" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', $site->site_name . ' - ' . $site->tagline)</title>
  <meta name="description" content="@yield('description', Str::limit($site->hero_subtitle ?? $site->about_text, 155))" />
  <link rel="canonical" href="{{ url()->current() }}" />
  <meta property="og:type" content="website" />
  <meta property="og:site_name" content="{{ $site->site_name }}" />
  <meta property="og:title" content="@yield('title', $site->site_name . ' - ' . $site->tagline)" />
  <meta property="og:description" content="@yield('description', Str::limit($site->hero_subtitle ?? $site->about_text, 155))" />
  <meta property="og:url" content="{{ url()->current() }}" />
  <meta name="twitter:card" content="summary" />
  <script>
    (function () {
      try {
        var t = localStorage.getItem("kt-theme");
        if (t === "dark" || (!t && window.matchMedia("(prefers-color-scheme: dark)").matches)) {
          document.documentElement.classList.add("dark");
        }
      } catch (e) {}
    })();
  </script>
  {{-- Critical CSS: agar splash screen tampil benar sebelum stylesheet utama termuat --}}
  <style>
    html { background: #ffffff; }
    html.dark { background: #0a0a0a; }
    #preloader {
      position: fixed;
      inset: 0;
      z-index: 100;
      display: grid;
      place-items: center;
      background: #ffffff;
    }
    html.dark #preloader { background: #0a0a0a; }
    #preloader .preloader-mark {
      margin: 0;
      font-family: Arial, Helvetica, sans-serif;
      font-size: 2rem;
      font-weight: 700;
      letter-spacing: 0.28em;
      text-indent: 0.28em;
      color: #171717;
      animation: pl-pulse 1.6s ease-in-out infinite;
    }
    html.dark #preloader .preloader-mark { color: #ffffff; }
    #preloader .preloader-bar {
      width: 128px;
      height: 2px;
      margin: 18px auto 0;
      overflow: hidden;
      border-radius: 9999px;
      background: #e5e5e5;
    }
    html.dark #preloader .preloader-bar { background: #262626; }
    #preloader .preloader-bar span {
      display: block;
      width: 45%;
      height: 100%;
      border-radius: inherit;
      background: #171717;
      animation: pl-slide 1.1s ease-in-out infinite;
    }
    html.dark #preloader .preloader-bar span { background: #ffffff; }
    #preloader .preloader-site {
      margin-top: 16px;
      font-family: Arial, Helvetica, sans-serif;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.24em;
      text-transform: uppercase;
      color: #a3a3a3;
    }
    @keyframes pl-slide {
      from { transform: translateX(-110%); }
      to   { transform: translateX(330%); }
    }
    @keyframes pl-pulse {
      0%, 100% { opacity: 1; }
      50%      { opacity: 0.45; }
    }
    @media (prefers-reduced-motion: reduce) {
      #preloader .preloader-mark,
      #preloader .preloader-bar span { animation: none; }
      #preloader .preloader-bar span { width: 100%; }
    }
  </style>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&family=Instrument+Serif:ital@0;1&display=swap" rel="stylesheet" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @yield('head')
</head>
<body class="bg-white font-sans text-neutral-900 antialiased dark:bg-neutral-950 dark:text-neutral-100">
  @php 
    $siteName = $settings->site_name ?? 'Unit Kerja Karang Taruna 01';
    $parts = explode(' ', $siteName);
    $lastWord = array_pop($parts);
    $mainTitle = implode(' ', $parts);
  @endphp

  <div id="preloader" aria-hidden="true">
    <div class="text-center">
      <p class="preloader-mark">{{ $siteName }}</p>
      <div class="preloader-bar"><span></span></div>
      <p class="preloader-site">{{ $site->site_name }}</p>
    </div>
  </div>
  <noscript><style>#preloader { display: none !important; }</style></noscript>

  <div id="nav-progress" aria-hidden="true"></div>

  @include('partials.navbar')

  <main>
    @yield('content')
  </main>

  @include('partials.footer')
  @include('partials.flash')
</body>
</html>
