<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'SMK Al-Madani Garut - Sekolah Menengah Kejuruan Berkarakter, Kuat, dan Cerdas')</title>
    <meta name="description" content="@yield('description', $site['description'])" />
    <meta name="keywords" content="SMK Al-Madani Garut, SMK Garut, sekolah kejuruan Garut, MPLB, PPLG, Perhotelan" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta name="theme-color" content="#1e3a8a" />

    <!-- Open Graph / media sosial -->
    <meta property="og:type" content="@yield('og_type', 'website')" />
    <meta property="og:site_name" content="{{ $site['name'] }}" />
    <meta property="og:locale" content="id_ID" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:title" content="@yield('title', 'SMK Al-Madani Garut - Website Resmi')" />
    <meta property="og:description" content="@yield('description', 'Sekolah Menengah Kejuruan Berkarakter, Kuat, dan Cerdas.')" />
    <meta property="og:image" content="@yield('og_image', asset($site['og_image']))" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image:alt" content="{{ $site['name'] }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('title', 'SMK Al-Madani Garut - Website Resmi')" />
    <meta name="twitter:description" content="@yield('description', 'Sekolah Menengah Kejuruan Berkarakter, Kuat, dan Cerdas.')" />
    <meta name="twitter:image" content="@yield('og_image', asset($site['og_image']))" />

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}" />
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/icon-192.png') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}" />
    <meta name="apple-mobile-web-app-title" content="SMK Al-Madani" />
    <link rel="manifest" href="{{ asset('site.webmanifest') }}" />

    <!-- Font Awesome untuk Icon Professional -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    @vite('resources/css/site.css')

    @php
        $schoolSocials = collect($site['socials'])
            ->filter(fn ($url) => filled($url) && $url !== '#')
            ->values()
            ->all();

        $schoolSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'School',
            'name' => $site['name'],
            'alternateName' => $site['short_name'],
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
            'image' => asset($site['og_image']),
            'description' => $site['description'],
            'telephone' => $site['phone_alt'],
            'email' => $site['email'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jalan Raya Samarang No. 28',
                'addressLocality' => 'Garut',
                'addressRegion' => 'Jawa Barat',
                'postalCode' => '44166',
                'addressCountry' => 'ID',
            ],
            'sameAs' => $schoolSocials,
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($schoolSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>

    @stack('head')
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    @yield('loading')

    @include('partials.navbar')

    <main id="main-content">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.floating')

    @vite('resources/js/site.js')
    @stack('scripts')
</body>
</html>
