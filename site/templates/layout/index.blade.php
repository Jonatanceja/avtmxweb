@props([
    'seoTitle' => null,
    'seoDescription' => null,
    'ogType' => 'website',
])
@php
    /** @var Kirby\Cms\Site $site */
    $site = site();
    $gtmId = $site->gtmId()->value();
    $gaId = $site->gaId()->value();
    $fbPixel = $site->fbPixel()->value();

    $page = page();
    $metaTitle = $seoTitle ?: $page->title()->value();
    $metaDescription = $seoDescription ?: $site->metaDescription()->or($site->tagline())->value();

    // Open Graph / Twitter
    $ogImageFile = $page->seoImage()->toFile()
        ?? $page->cover()->toFile()
        ?? $page->heroImage()->toFile()
        ?? $site->ogImage()->toFile();
    $ogImageUrl = $ogImageFile ? $ogImageFile->webp(1200) : url('/images/hero-bg.webp');

    // Structured data (JSON-LD) — TravelAgency / tour operator.
    $sameAs = array_values(array_filter([
        $site->instagram()->value(),
        $site->facebook()->value(),
        $site->tiktok()->value(),
        $site->youtube()->value(),
    ]));
    $jsonLd = array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'TravelAgency',
        'name' => $site->title()->value(),
        'description' => $site->metaDescription()->or($site->tagline())->value(),
        'url' => $site->url(),
        'logo' => $site->logo()->toFile()?->url() ?? url('/images/logo.webp'),
        'image' => $ogImageUrl,
        'telephone' => $site->phone()->value(),
        'email' => $site->email()->value(),
        'address' => $site->address()->isNotEmpty() ? [
            '@type' => 'PostalAddress',
            'addressLocality' => $site->address()->value(),
            'addressCountry' => 'MX',
        ] : null,
        'sameAs' => $sameAs ?: null,
    ]);
@endphp
<!doctype html>
<html lang="{{ kirby()->language()?->code() ?? 'es' }}" class="dark">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="@csrf()">
    <meta name="theme-color" content="#0d0512" media="(prefers-color-scheme: dark)">
    <meta name="theme-color" content="#faf7fb" media="(prefers-color-scheme: light)">

    <title>{{ $metaTitle }} | {{ $site->title() }}</title>
    @if ($metaDescription)
        <meta name="description" content="{{ $metaDescription }}">
    @endif
    <link rel="canonical" href="{{ $page->url() }}">

    {{-- Open Graph --}}
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="{{ $site->title() }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    @if ($metaDescription)
        <meta property="og:description" content="{{ $metaDescription }}">
    @endif
    <meta property="og:url" content="{{ $page->url() }}">
    <meta property="og:image" content="{{ $ogImageUrl }}">
    <meta property="og:locale" content="es_MX">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    @if ($metaDescription)
        <meta name="twitter:description" content="{{ $metaDescription }}">
    @endif
    <meta name="twitter:image" content="{{ $ogImageUrl }}">

    @php
        $favicon = $site->favicon()->toFile();
        $faviconMime = ['svg' => 'image/svg+xml', 'png' => 'image/png', 'ico' => 'image/x-icon', 'gif' => 'image/gif'];
    @endphp
    @if ($favicon)
        <link rel="icon" href="{{ $favicon->url() }}" type="{{ $faviconMime[$favicon->extension()] ?? 'image/svg+xml' }}">
    @else
        <link rel="icon" href="{{ url('/images/favicon.svg') }}" type="image/svg+xml">
    @endif

    {{-- Structured data --}}
    <script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    {{-- No-flash theme: apply stored/preferred theme before first paint --}}
    <script>
        (function () {
            try {
                var pref = localStorage.getItem('avtmx-theme');
                if (pref !== 'light' && pref !== 'dark' && pref !== 'system') pref = 'system';
                var t = pref === 'system'
                    ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                    : pref;
                var r = document.documentElement;
                r.classList.toggle('dark', t === 'dark');
                r.classList.toggle('light', t === 'light');
                r.dataset.theme = t;
                r.dataset.themePref = pref;
            } catch (e) {}
        })();
    </script>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Bowlby+One&family=Archivo:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    {{-- Google Tag Manager --}}
    @if ($gtmId)
        <script>
            (function (w, d, s, l, i) {
                w[l] = w[l] || []; w[l].push({ 'gtm.start': new Date().getTime(), event: 'gtm.js' });
                var f = d.getElementsByTagName(s)[0], j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true; j.src = 'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', '{{ $gtmId }}');
        </script>
    @endif

    {{-- Google Analytics 4 (gtag) --}}
    @if ($gaId)
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag() { dataLayer.push(arguments); }
            gtag('js', new Date());
            gtag('config', '{{ $gaId }}');
        </script>
    @endif

    {{-- Meta (Facebook) Pixel --}}
    @if ($fbPixel)
        <script>
            !function (f, b, e, v, n, t, s) {
                if (f.fbq) return; n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments) };
                if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0'; n.queue = [];
                t = b.createElement(e); t.async = !0; t.src = v; s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window, document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $fbPixel }}'); fbq('track', 'PageView');
        </script>
        <noscript><img height="1" width="1" style="display:none"
                src="https://www.facebook.com/tr?id={{ $fbPixel }}&ev=PageView&noscript=1" /></noscript>
    @endif

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>

<body class="bg-bg text-ink">
    @if ($gtmId)
        <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ $gtmId }}" height="0" width="0"
                style="display:none;visibility:hidden"></iframe></noscript>
    @endif

    {{ $slot }}
</body>

</html>
