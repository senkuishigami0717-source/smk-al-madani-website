<nav class="navbar">
    <div class="nav-left">
        <div class="logo-bulat">
            <img src="{{ asset('images/logo-128.png') }}" alt="Logo SMK Al-Madani" width="48" height="48" />
        </div>
        <div>
            <h1>{{ $site['short_name'] }} GARUT</h1>
            <p>{{ $site['tagline'] }}</p>
        </div>
    </div>
    <div class="nav-links">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang</a>
        <a href="{{ route('home') }}#layanan">Layanan</a>
        <a href="{{ route('home') }}#program" class="{{ request()->routeIs('jurusan.*') ? 'active' : '' }}">Program</a>
        <a href="{{ route('berita.index') }}" class="{{ request()->routeIs('berita.*') ? 'active' : '' }}">Berita</a>
        <a href="{{ route('galeri') }}" class="{{ request()->routeIs('galeri') ? 'active' : '' }}">Galeri</a>
        <a href="{{ route('ekskul.index') }}" class="{{ request()->routeIs('ekskul.*') ? 'active' : '' }}">Ekstrakurikuler</a>
        <a href="{{ $site['virtual_tour'] }}" target="_blank" rel="noopener"><i class="fas fa-globe"></i> Virtual Tour</a>
        <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
    </div>
    <div class="nav-right">
        @if (request()->routeIs('berita.*', 'galeri', 'ekskul.*'))
            <form class="search-form" action="{{ route('berita.index') }}" method="GET" role="search">
                <label class="sr-only" for="siteSearch">Cari berita</label>
                <input type="search" id="siteSearch" name="q" value="{{ request('q') }}" placeholder="Search..." class="search-box" />
            </form>
        @endif
        <button class="btn-theme" id="themeToggle" title="Ganti Tema" aria-label="Ganti tema" type="button"><i class="fas fa-moon"></i></button>
        @auth
            <a href="{{ route('dashboard') }}" class="btn-dashboard" title="Buka dashboard"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="{{ route('profile.edit') }}" class="btn-login" title="Profil saya"><i class="fas fa-user-circle"></i> Profil</a>
        @else
            <a href="{{ route('login') }}" class="btn-login">Login</a>
        @endauth
        <button class="btn-menu" id="menuToggle" title="Buka menu" aria-label="Buka menu" type="button"><i class="fas fa-bars"></i></button>
    </div>
</nav>

<div class="mobile-menu" id="mobileMenu">
    @if (request()->routeIs('berita.*', 'galeri', 'ekskul.*'))
        <form class="mobile-search" action="{{ route('berita.index') }}" method="GET" role="search">
            <label class="sr-only" for="mobileSearch">Cari berita</label>
            <input type="search" id="mobileSearch" name="q" value="{{ request('q') }}" placeholder="Cari berita..." />
        </form>
    @endif
    <a href="{{ route('home') }}">Beranda</a>
    <a href="{{ route('tentang') }}">Tentang</a>
    <a href="{{ route('home') }}#layanan">Layanan</a>
    <a href="{{ route('home') }}#program">Program Keahlian</a>
    <a href="{{ route('berita.index') }}">Berita</a>
    <a href="{{ route('galeri') }}">Galeri</a>
    <a href="{{ route('ekskul.index') }}">Ekstrakurikuler</a>
    <a href="{{ $site['virtual_tour'] }}" target="_blank" rel="noopener"><i class="fas fa-globe"></i> Virtual Tour</a>
    <a href="{{ route('kontak') }}">Kontak</a>
    <button class="btn-theme" id="themeToggleMobile" title="Ganti Tema" aria-label="Ganti tema" type="button"><i class="fas fa-moon"></i></button>
    @auth
        <a href="{{ route('dashboard') }}" class="btn-dashboard"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="{{ route('profile.edit') }}" class="btn-login"><i class="fas fa-user-circle"></i> Profil</a>
    @else
        <a href="{{ route('login') }}" class="btn-login">Login</a>
    @endauth
</div>
