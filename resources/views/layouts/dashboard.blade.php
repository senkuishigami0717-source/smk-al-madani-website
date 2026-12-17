<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>{{ $pageTitle ?? 'Dashboard' }} - SMK Al-Madani Garut</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32.png') }}" />
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}" />
    <meta name="theme-color" content="#1e3a8a" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    @vite('resources/css/dashboard.css')
    @stack('head')
</head>
<body class="admin-body">
    @php
        $user = auth()->user();
        $role = $user?->role ?? 'pengguna';
        $isAdmin = $role === 'admin';
        $isGuru = $role === 'guru';
        $isKepsek = $role === 'kepsek';
        $isEkskul = $role === 'ekskul';
        $isPengguna = $role === 'pengguna';
        $currentSection = $section ?? 'dashboard';

        $sidebarClass = match ($role) {
            'guru' => 'guru-sidebar',
            'kepsek' => 'kepsek-sidebar',
            'ekskul' => 'ekskul-sidebar',
            default => '',
        };
        $avatarClass = match ($role) {
            'guru' => 'guru',
            'kepsek' => 'kepsek',
            'ekskul' => 'ekskul',
            default => '',
        };
        $panelName = match ($role) {
            'guru' => 'Guru Panel',
            'kepsek' => 'Kepala Sekolah Panel',
            'ekskul' => 'Panel Ekstrakurikuler',
            'pengguna' => 'Panel Pengguna',
            default => 'Admin Panel',
        };
        $defaultJabatan = match ($role) {
            'guru' => 'Guru',
            'kepsek' => 'Kepala Sekolah',
            'ekskul' => 'Pengelola Ekskul',
            'pengguna' => 'Pengguna',
            default => 'Administrator',
        };

        $profileMenu = ['section' => 'profil', 'route' => 'profile.edit', 'icon' => 'fa-user-circle', 'label' => 'Profil Saya'];
        $websiteMenu = ['section' => 'beranda', 'route' => 'home', 'icon' => 'fa-globe', 'label' => 'Lihat Website', 'new_tab' => true];

        $menus = $isAdmin
            ? [
                ['section' => 'dashboard', 'route' => 'admin.dashboard', 'icon' => 'fa-th-large', 'label' => 'Dashboard'],
                ['section' => 'statistik', 'route' => 'admin.statistik.edit', 'icon' => 'fa-chart-bar', 'label' => 'Kelola Statistik'],
                ['section' => 'berita', 'route' => 'admin.berita.index', 'icon' => 'fa-newspaper', 'label' => 'Kelola Berita'],
                ['section' => 'galeri', 'route' => 'admin.galeri.index', 'icon' => 'fa-images', 'label' => 'Kelola Galeri'],
                ['section' => 'ekstrakurikuler', 'route' => 'admin.ekskul.index', 'icon' => 'fa-running', 'label' => 'Ekstrakurikuler'],
                ['section' => 'jurusan', 'route' => 'admin.jurusan.index', 'icon' => 'fa-graduation-cap', 'label' => 'Program Keahlian'],
                ['section' => 'testimoni', 'route' => 'admin.testimoni.index', 'icon' => 'fa-quote-left', 'label' => 'Testimoni Alumni'],
                ['section' => 'tentang', 'route' => 'admin.tentang.edit', 'icon' => 'fa-info-circle', 'label' => 'Tentang Kami'],
                ['section' => 'guru', 'route' => 'admin.guru.index', 'icon' => 'fa-chalkboard-teacher', 'label' => 'Guru & Staff'],
                ['section' => 'siswa', 'route' => 'admin.siswa.index', 'icon' => 'fa-user-graduate', 'label' => 'Data Siswa'],
                ['section' => 'jadwal', 'route' => 'admin.jadwal.index', 'icon' => 'fa-calendar-week', 'label' => 'Jadwal Pelajaran'],
                ['section' => 'pengguna', 'route' => 'admin.pengguna.index', 'icon' => 'fa-users-cog', 'label' => 'Kelola Pengguna'],
                ['section' => 'pesan', 'route' => 'admin.pesan.index', 'icon' => 'fa-envelope', 'label' => 'Pesan Kontak', 'badge' => $adminPesanBaru ?? 0],
                ['section' => 'reset', 'route' => 'admin.reset.show', 'icon' => 'fa-redo', 'label' => 'Reset Data'],
            ]
            : ($isGuru
                ? [
                    ['section' => 'dashboard', 'route' => 'guru.dashboard', 'icon' => 'fa-th-large', 'label' => 'Dashboard'],
                    ['section' => 'nilai', 'route' => 'guru.nilai.index', 'icon' => 'fa-edit', 'label' => 'Input Nilai'],
                    ['section' => 'absensi', 'route' => 'guru.absensi.index', 'icon' => 'fa-user-check', 'label' => 'Absensi Siswa'],
                    ['section' => 'jadwal', 'route' => 'guru.jadwal.index', 'icon' => 'fa-calendar-week', 'label' => 'Jadwal Mengajar'],
                    ['section' => 'siswa', 'route' => 'guru.siswa.index', 'icon' => 'fa-users', 'label' => 'Data Siswa'],
                    ['section' => 'pengumuman', 'route' => 'guru.pengumuman.index', 'icon' => 'fa-bullhorn', 'label' => 'Buat Pengumuman'],
                ]
                : ($isKepsek
                    ? [
                        ['section' => 'dashboard', 'route' => 'kepsek.dashboard', 'icon' => 'fa-th-large', 'label' => 'Dashboard'],
                        ['section' => 'laporan-akademik', 'route' => 'kepsek.laporan.index', 'icon' => 'fa-chart-line', 'label' => 'Laporan Akademik'],
                        ['section' => 'monitoring-guru', 'route' => 'kepsek.monitoring.guru', 'icon' => 'fa-user-tie', 'label' => 'Monitoring Guru'],
                        ['section' => 'monitoring-siswa', 'route' => 'kepsek.monitoring.siswa', 'icon' => 'fa-user-graduate', 'label' => 'Monitoring Siswa'],
                        ['section' => 'jadwal', 'route' => 'kepsek.jadwal.index', 'icon' => 'fa-calendar-week', 'label' => 'Jadwal Pelajaran'],
                        ['section' => 'approval', 'route' => 'kepsek.approval.index', 'icon' => 'fa-check-circle', 'label' => 'Approval Berita', 'badge' => $kepsekApprovalCount ?? 0],
                        ['section' => 'berita', 'route' => 'kepsek.berita.index', 'icon' => 'fa-newspaper', 'label' => 'Semua Berita'],
                        ['section' => 'pengumuman', 'route' => 'kepsek.pengumuman.index', 'icon' => 'fa-bullhorn', 'label' => 'Buat Pengumuman'],
                    ]
                    : ($isEkskul
                        ? [
                            ['section' => 'dashboard', 'route' => 'ekskul.dashboard', 'icon' => 'fa-th-large', 'label' => 'Dashboard'],
                            ['section' => 'profil-ekskul', 'route' => 'ekskul.profil.edit', 'icon' => 'fa-running', 'label' => 'Profil Ekskul'],
                            ['section' => 'galeri-ekskul', 'route' => 'ekskul.galeri.index', 'icon' => 'fa-images', 'label' => 'Galeri Foto'],
                        ]
                        : [
                            $profileMenu,
                            $websiteMenu,
                        ])));

        if (! $isPengguna) {
            $menus[] = $profileMenu;
            $menus[] = $websiteMenu;
        }
    @endphp

    <button class="admin-menu-toggle" id="adminMenuToggle" type="button" aria-label="Buka menu">
        <i class="fas fa-bars"></i>
    </button>
    <div class="admin-overlay" id="adminOverlay"></div>

    <aside class="admin-sidebar {{ $sidebarClass }}" id="adminSidebar">
        <button class="sidebar-close" id="sidebarClose" type="button" aria-label="Tutup menu">
            <i class="fas fa-times"></i>
        </button>
        <div class="sidebar-brand">
            <div class="sidebar-brand-logo">
                <img src="{{ asset('images/logo-128.png') }}" alt="Logo SMK Al-Madani" />
            </div>
            <div class="sidebar-brand-text">
                <h2>SMK Al-Madani Garut</h2>
                <p>{{ $panelName }}</p>
            </div>
        </div>

        <ul class="sidebar-menu">
            @foreach ($menus as $menu)
                <li>
                    <a href="{{ route($menu['route']) }}" @class(['active' => $currentSection === $menu['section']]) @if (! empty($menu['new_tab'])) target="_blank" rel="noopener" title="Buka di tab baru" @endif>
                        <i class="fas {{ $menu['icon'] }} menu-icon"></i> {{ $menu['label'] }}
                        @if (! empty($menu['new_tab']))
                            <i class="fas fa-arrow-up-right-from-square" style="margin-left: auto; font-size: 11px; opacity: 0.7"></i>
                        @endif
                        @if (isset($menu['badge']))
                            <span class="menu-badge">{{ $menu['badge'] }}</span>
                        @endif
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="sidebar-logout">
            <form action="{{ route('logout') }}" method="POST" data-confirm="Yakin mau log out?">
                @csrf
                <button type="submit"><i class="fas fa-sign-out-alt menu-icon"></i> Log Out</button>
            </form>
        </div>
    </aside>

    <main class="admin-main">
        <div class="admin-header">
            <div>
                <h1>{{ $pageTitle ?? 'Dashboard' }}</h1>
                <p class="welcome-text">{{ $pageSubtitle ?? '' }}</p>
            </div>
            <a href="{{ route('profile.edit') }}" class="admin-user admin-user-link" title="Edit profil saya">
                <div class="admin-user-info">
                    <h4>{{ $user->nama }}</h4>
                    <p>{{ $user->jabatan ?: $defaultJabatan }}</p>
                </div>
                <div class="admin-user-avatar {{ $avatarClass }}">
                    @if ($user->foto)
                        <img src="{{ asset($user->foto) }}" alt="Foto profil {{ $user->nama }}" />
                    @else
                        {{ $user->avatar }}
                    @endif
                </div>
            </a>
        </div>

        @if (session('success'))
            <div class="admin-alert success" role="status">
                <i class="fas fa-check-circle"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="admin-alert error" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    @yield('modals')

    @vite('resources/js/dashboard.js')
    @stack('scripts')
</body>
</html>
