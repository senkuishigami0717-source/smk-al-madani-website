@extends('layouts.dashboard')

@section('content')
    @if (! $ekskul)
        <div class="admin-card">
            <div class="empty-state">
                <i class="fas fa-link-slash"></i>
                Akun Anda belum terhubung ke data ekstrakurikuler. Silakan hubungi admin sekolah.
            </div>
        </div>
    @else
        <div class="welcome-banner welcome-ekskul">
            <div class="welcome-banner-content">
                <h2>Halo, {{ auth()->user()->nama_depan }}!</h2>
                <p>Kelola profil {{ $ekskul->nama }} agar informasi di website selalu terbaru.</p>
            </div>
            <div class="welcome-emoji"><i class="fas fa-running"></i></div>
        </div>

        <div class="admin-stats">
            <div class="stat-box">
                <div class="stat-icon blue"><i class="fas fa-layer-group"></i></div>
                <div class="stat-value" style="font-size: 20px">{{ $ekskul->kategori }}</div>
                <div class="stat-label">Kategori Ekskul</div>
            </div>
            <div class="stat-box">
                <div class="stat-icon green"><i class="fas fa-circle-check"></i></div>
                <div class="stat-value" style="font-size: 20px">{{ $ekskul->profil_lengkap ? 'Lengkap' : 'Belum' }}</div>
                <div class="stat-label">Kelengkapan Profil</div>
            </div>
            <div class="stat-box">
                <div class="stat-icon orange"><i class="fas fa-clock"></i></div>
                <div class="stat-value" style="font-size: 18px">{{ $ekskul->updated_at?->format('d/m/Y') ?? '-' }}</div>
                <div class="stat-label">Terakhir Diperbarui</div>
            </div>
            <div class="stat-box">
                <div class="stat-icon purple"><i class="fas fa-user-shield"></i></div>
                <div class="stat-value" style="font-size: 18px">{{ auth()->user()->status === 'aktif' ? 'Aktif' : 'Nonaktif' }}</div>
                <div class="stat-label">Status Akun</div>
            </div>
        </div>

        <div class="admin-grid">
            <div class="admin-card">
                <div class="admin-card-header">
                    <h3>Profil {{ $ekskul->nama }}</h3>
                    <a href="{{ route('ekskul.show', $ekskul->slug) }}" target="_blank" rel="noopener" class="status-badge info" style="text-decoration: none">
                        Lihat Halaman Publik <i class="fas fa-arrow-up-right-from-square" style="font-size: 10px"></i>
                    </a>
                </div>
                <div class="ekskul-photo-row" style="margin-bottom: 0">
                    <div class="ekskul-photo">
                        <img src="{{ $ekskul->gambar_url }}" alt="{{ $ekskul->nama }}" />
                    </div>
                    <div style="flex: 1 1 220px; min-width: 0">
                        <h4 style="font-size: 16px; font-weight: 800; color: #111827; margin-bottom: 6px">{{ $ekskul->nama }}</h4>
                        <p style="font-size: 13px; color: #6b7280; line-height: 1.7; margin-bottom: 14px">
                            {{ $ekskul->deskripsi ?: 'Deskripsi ekskul belum diisi. Lengkapi melalui tombol di bawah.' }}
                        </p>
                        <a href="{{ route('ekskul.profil.edit') }}" class="admin-add-btn" style="background: #0f766e; text-decoration: none">
                            <i class="fas fa-pen-to-square"></i> Edit Profil &amp; Foto
                        </a>
                    </div>
                </div>
            </div>

            <div class="admin-card">
                <div class="admin-card-header">
                    <h3>Kelengkapan Profil</h3>
                </div>
                <ul class="profil-checklist">
                    <li class="{{ filled($ekskul->nama) ? 'done' : 'todo' }}">
                        <i class="fas {{ filled($ekskul->nama) ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>
                        Nama ekskul
                    </li>
                    <li class="{{ filled($ekskul->kategori) ? 'done' : 'todo' }}">
                        <i class="fas {{ filled($ekskul->kategori) ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>
                        Kategori
                    </li>
                    <li class="{{ filled($ekskul->deskripsi) ? 'done' : 'todo' }}">
                        <i class="fas {{ filled($ekskul->deskripsi) ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>
                        Deskripsi
                    </li>
                    <li class="{{ filled($ekskul->gambar) ? 'done' : 'todo' }}">
                        <i class="fas {{ filled($ekskul->gambar) ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>
                        Foto / logo ekskul
                    </li>
                </ul>
                <p class="form-hint" style="margin-top: 16px">
                    <i class="fas fa-circle-info"></i> Setiap perubahan langsung tampil di halaman publik website.
                </p>
            </div>
        </div>
    @endif
@endsection
