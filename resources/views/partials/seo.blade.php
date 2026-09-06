@php
    // Canonical dibersihkan dari parameter pelacak, tapi tetap sadar-pagination
    // (?page=2) dan filter kategori sehingga tiap varian kanonik ke dirinya.
    $canonical = request()->fullUrlWithoutQuery([
        'utm_source', 'utm_medium', 'utm_campaign', 'utm_term',
        'utm_content', 'ref', 'fbclid', 'gclid',
    ]);

    $seoTitle = trim($__env->yieldContent('title')) ?: ($site->site_name.' — '.$site->tagline);
    $seoDescription = trim($__env->yieldContent('description'))
        ?: Str::limit($site->hero_subtitle ?: $site->about_text, 155);
    $seoImage = trim($__env->yieldContent('og-image'));
    $ogType = trim($__env->yieldContent('og-type')) ?: 'website';

    $logoUrl = $site->logo ? asset('storage/'.$site->logo) : asset('Picture1.png');

    // Normalisasi ke URL absolut HTTPS.
    // - Path relatif → dihitung dari host request (bukan APP_URL, supaya kebal
    //   terhadap pengaturan APP_URL yang salah seperti http://localhost).
    // - URL absolut dengan host localhost → ganti host dengan host request.
    // - URL absolut eksternal → cukup dipaksa HTTPS.
    $toAbsoluteHttps = function (string $path) {
        $requestHost = request()->getHttpHost();

        if (preg_match('#^https?://#i', $path)) {
            $urlHost = strtolower(parse_url($path, PHP_URL_HOST) ?? '');
            if (in_array($urlHost, ['localhost', '127.0.0.1'], true)) {
                return preg_replace('#^https?://[^/]+#i', 'https://' . $requestHost, $path);
            }
            return preg_replace('#^http://#i', 'https://', $path);
        }

        return 'https://' . rtrim($requestHost, '/') . '/' . ltrim($path, '/');
    };

    $canonicalHttps = $toAbsoluteHttps($canonical);

    $sameAs = collect([
        $site->instagram ? 'https://instagram.com/'.ltrim($site->instagram, '@') : null,
        $site->tiktok ? 'https://tiktok.com/@'.ltrim($site->tiktok, '@') : null,
        str_starts_with((string) $site->youtube, 'http')
            ? $site->youtube
            : ($site->youtube ? 'https://youtube.com/@'.ltrim($site->youtube, '@') : null),
    ])->filter()->values()->all();

    $organization = array_filter([
        '@type' => 'Organization',
        '@id' => url('/').'#organization',
        'name' => $site->site_name,
        'url' => url('/'),
        'logo' => ['@type' => 'ImageObject', 'url' => $logoUrl],
        'description' => Str::limit($site->about_text ?: $site->tagline, 200),
        $site->est_year ? 'foundingDate' : null => (string) $site->est_year,
        $site->email ? 'email' : null => $site->email,
        $site->phone ? 'telephone' : null => $site->phone,
        $sameAs ? 'sameAs' : null => $sameAs,
        $site->address ? 'address' : null => [
            '@type' => 'PostalAddress',
            'streetAddress' => $site->address,
            'addressCountry' => 'ID',
        ],
    ], fn ($v) => $v !== null);

    $websiteJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => $site->site_name,
        'url' => url('/'),
        'inLanguage' => 'id-ID',
        'publisher' => ['@id' => url('/').'#organization'],
    ];
@endphp

<title>{{ $seoTitle }}</title>
<meta name="description" content="{{ $seoDescription }}" />
<meta name="robots" content="@yield('robots', 'index, follow, max-image-preview:large')" />
<meta name="author" content="{{ $site->site_name }}" />
<meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)" />
<meta name="theme-color" content="#0a0a0a" media="(prefers-color-scheme: dark)" />

<link rel="canonical" href="{{ $canonical }}" />
<link rel="alternate" type="application/rss+xml" title="RSS {{ $site->site_name }}" href="{{ route('feed') }}" />

{{-- Open Graph --}}
<meta property="og:locale" content="id_ID" />
<meta property="og:type" content="{{ $ogType }}" />
<meta property="og:site_name" content="{{ $site->site_name }}" />
<meta property="og:title" content="{{ $seoTitle }}" />
<meta property="og:description" content="{{ $seoDescription }}" />
<meta property="og:url" content="{{ $canonicalHttps }}" />
<meta property="og:image" content="{{ $toAbsoluteHttps($seoImage ?: $logoUrl) }}" />
<meta property="og:image:secure_url" content="{{ $toAbsoluteHttps($seoImage ?: $logoUrl) }}" />
<meta property="og:image:alt" content="{{ $seoTitle }}" />
<meta property="og:image:width" content="@yield('og-image-width', '1200')" />
<meta property="og:image:height" content="@yield('og-image-height', '630')" />

{{-- Twitter/X --}}
<meta name="twitter:card" content="{{ $seoImage ? 'summary_large_image' : 'summary' }}" />
<meta name="twitter:title" content="{{ $seoTitle }}" />
<meta name="twitter:description" content="{{ $seoDescription }}" />
@if ($seoImage)
    <meta name="twitter:image" content="{{ $toAbsoluteHttps($seoImage) }}" />
@endif

{{-- Structured data global --}}
<script type="application/ld+json">{!! json_encode($organization, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<script type="application/ld+json">{!! json_encode($websiteJsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
