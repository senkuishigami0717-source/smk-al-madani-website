<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Login - SMK Al-Madani Garut')</title>
    <meta name="robots" content="noindex, nofollow" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}" />
    <meta name="theme-color" content="#1e3a8a" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    @vite('resources/css/site.css')
</head>
<body class="login-page">
    <a href="{{ route('home') }}" class="back-home"><i class="fas fa-arrow-left"></i> Kembali ke Beranda</a>

    @yield('content')

    @vite('resources/js/site.js')
</body>
</html>
