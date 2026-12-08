@extends('layouts.dashboard')

@section('content')
    <div class="welcome-banner welcome-kepsek">
        <div class="welcome-banner-content">
            <h2>Selamat datang, {{ auth()->user()->nama_depan }}!</h2>
            <p>Pantau seluruh aktivitas akademik dan non-akademik SMK Al-Madani Garut.</p>
        </div>
        <div class="welcome-emoji"><i class="fas fa-user-tie"></i></div>
    </div>

    <div class="admin-stats">
        <div class="stat-box">
            <div class="stat-icon blue"><i class="fas fa-user-graduate"></i></div>
            <div class="stat-value">{{ $data['siswa'] }}</div>
            <div class="stat-label">Total Siswa</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon green"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="stat-value">{{ $data['guru'] }}</div>
            <div class="stat-label">Guru &amp; Staff</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon orange"><i class="fas fa-star"></i></div>
            <div class="stat-value">{{ $data['rata'] }}</div>
            <div class="stat-label">Rata-rata Nilai</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon purple"><i class="fas fa-clipboard-check"></i></div>
            <div class="stat-value">{{ $data['kehadiran'] }}%</div>
            <div class="stat-label">Kehadiran</div>
        </div>
    </div>

    <div class="admin-grid">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3>Performa Akademik per Jurusan</h3>
                <select class="dropdown" aria-label="Periode akademik">
                    <option>Semester Ini</option>
                    <option>Semester Lalu</option>
                </select>
            </div>
            <div class="progress-list">
                @forelse ($data['performa'] as $item)
                    <div class="progress-item">
                        <div class="progress-header">
                            <span>{{ $item['nama'] }} ({{ $item['siswa'] }} siswa)</span>
                            <span>{{ $item['rata'] }}%</span>
                        </div>
                        <div class="progress-track">
                            <div class="progress-fill {{ $item['warna'] }}" style="width: {{ min(100, max(0, $item['rata'])) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="empty-state">Belum ada data jurusan</p>
                @endforelse
            </div>
            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #f3f4f6">
                <p style="font-size: 13px; color: #6b7280">
                    <i class="fas fa-chart-bar"></i> Rata-rata nilai seluruh sekolah:
                    <strong style="color: #16a34a">{{ $data['rata'] }}%</strong>
                </p>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3>Aktivitas Terbaru</h3>
            </div>
            <div class="activity-list">
                <div class="activity-item">
                    <div class="activity-icon blue"><i class="fas fa-newspaper"></i></div>
                    <div class="activity-info">
                        <h4>Total Berita</h4>
                        <p>{{ $data['berita'] }} berita aktif</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon orange"><i class="fas fa-envelope"></i></div>
                    <div class="activity-info">
                        <h4>Pesan Masuk</h4>
                        <p>{{ $data['pesan'] }} pesan</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon green"><i class="fas fa-edit"></i></div>
                    <div class="activity-info">
                        <h4>Nilai Diinput</h4>
                        <p>{{ $data['nilai'] }} nilai</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon purple"><i class="fas fa-user-check"></i></div>
                    <div class="activity-info">
                        <h4>Absensi Dicatat</h4>
                        <p>{{ $data['absensi'] }} record</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
