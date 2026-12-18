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
        @php($checklist = $ekskul->checklist_profil)
        @php($selesai = collect($checklist)->where('done', true)->count())

        <div class="welcome-banner welcome-ekskul">
            <div class="welcome-banner-content">
                <h2>Halo, {{ auth()->user()->nama_depan }}!</h2>
                <p>Kelola profil, info pendaftaran, dan galeri foto {{ $ekskul->nama }} agar informasi di website selalu terbaru.</p>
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
                <div class="stat-value" style="font-size: 20px">{{ $selesai }}/{{ count($checklist) }}</div>
                <div class="stat-label">Kelengkapan Profil</div>
            </div>
            <div class="stat-box">
                <div class="stat-icon orange"><i class="fas fa-images"></i></div>
                <div class="stat-value" style="font-size: 20px">{{ $jumlahFoto }} Foto</div>
                <div class="stat-label">Galeri Kegiatan</div>
            </div>
            <div class="stat-box">
                <div class="stat-icon purple"><i class="fas fa-bullhorn"></i></div>
                <div class="stat-value" style="font-size: 17px">{{ $ekskul->status_tampil }}</div>
                <div class="stat-label">Status Pendaftaran</div>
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
                <div class="ekskul-photo-row">
                    <div class="ekskul-photo {{ $ekskul->logo_gelap ? 'ekskul-photo-dark' : '' }}">
                        <img src="{{ $ekskul->gambar_url }}" alt="{{ $ekskul->nama }}" />
                    </div>
                    <div style="flex: 1 1 220px; min-width: 0">
                        <h4 style="font-size: 16px; font-weight: 800; color: #111827; margin-bottom: 6px">{{ $ekskul->nama }}</h4>
                        <p style="font-size: 13px; color: #6b7280; line-height: 1.7; margin-bottom: 14px">
                            {{ $ekskul->deskripsi ?: 'Deskripsi ekskul belum diisi. Lengkapi melalui tombol di bawah.' }}
                        </p>
                        <div class="admin-actions">
                            <a href="{{ route('ekskul.profil.edit') }}" class="admin-add-btn" style="background: #0f766e; text-decoration: none">
                                <i class="fas fa-pen-to-square"></i> Edit Profil &amp; Info
                            </a>
                            <a href="{{ route('ekskul.galeri.index') }}" class="admin-add-btn" style="background: #1e3a8a; text-decoration: none">
                                <i class="fas fa-images"></i> Kelola Galeri Foto
                            </a>
                        </div>
                    </div>
                </div>

                <hr class="profile-divider" />

                @if ($ekskul->fotos->isNotEmpty())
                    <div class="ekskul-dashboard-galeri">
                        @foreach ($ekskul->fotos as $foto)
                            <a href="{{ route('ekskul.galeri.index') }}" title="{{ $foto->keterangan ?: 'Foto galeri' }}">
                                <img src="{{ $foto->gambar_url }}" alt="{{ $foto->keterangan ?: 'Foto kegiatan '.$ekskul->nama }}" loading="lazy" />
                            </a>
                        @endforeach
                    </div>
                    <p class="form-hint" style="margin-top: 10px">
                        <i class="fas fa-circle-info"></i>
                        Menampilkan {{ min(4, $jumlahFoto) }} dari {{ $jumlahFoto }} foto galeri. Terakhir diperbarui {{ $ekskul->updated_at?->format('d/m/Y H:i') ?? '-' }}.
                    </p>
                @else
                    <p class="form-hint">
                        <i class="fas fa-circle-info"></i>
                        Belum ada foto kegiatan di galeri. Terakhir diperbarui {{ $ekskul->updated_at?->format('d/m/Y H:i') ?? '-' }}.
                    </p>
                @endif
            </div>

            <div class="admin-card">
                <div class="admin-card-header">
                    <h3>Kelengkapan Profil ({{ $selesai }}/{{ count($checklist) }})</h3>
                </div>
                <ul class="profil-checklist">
                    @foreach ($checklist as $item)
                        <li class="{{ $item['done'] ? 'done' : 'todo' }}">
                            <i class="fas {{ $item['done'] ? 'fa-circle-check' : 'fa-circle-exclamation' }}"></i>
                            {{ $item['label'] }}
                        </li>
                    @endforeach
                </ul>
                <p class="form-hint" style="margin-top: 16px">
                    <i class="fas fa-circle-info"></i> Setiap perubahan di Profil Ekskul dan Galeri Foto langsung tampil di halaman publik website.
                </p>
            </div>
        </div>
    @endif
@endsection
