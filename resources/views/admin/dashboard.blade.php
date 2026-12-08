@extends('layouts.dashboard')

@section('content')
    <div class="welcome-banner">
        <div class="welcome-banner-content">
            <h2>Halo, {{ auth()->user()->nama_depan }}!</h2>
            <p>Selamat datang di Madani Management System. Semua fitur siap kamu kelola.</p>
        </div>
        <div class="welcome-emoji"><i class="fas fa-bullseye"></i></div>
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
            <div class="stat-icon orange"><i class="fas fa-newspaper"></i></div>
            <div class="stat-value">{{ $data['berita'] }}</div>
            <div class="stat-label">Total Berita</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon purple"><i class="fas fa-envelope"></i></div>
            <div class="stat-value">{{ $data['pesan_baru'] }}</div>
            <div class="stat-label">Pesan Baru</div>
        </div>
    </div>

    <div class="admin-grid">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3>Statistik Pengunjung</h3>
                <select class="dropdown" aria-label="Periode statistik">
                    <option>Bulan Ini</option>
                    <option>Minggu Ini</option>
                </select>
            </div>
            <div class="chart-container">
                <div class="chart-lines">
                    <div class="line" style="top: 0%"><span>80</span></div>
                    <div class="line" style="top: 25%"><span>60</span></div>
                    <div class="line" style="top: 50%"><span>40</span></div>
                    <div class="line" style="top: 75%"><span>20</span></div>
                    <div class="line" style="top: 100%"><span>0</span></div>
                </div>
                <div class="chart-bar-wrap">
                    <div class="chart-bar" style="height: 90%" data-value="72"></div>
                    <div class="chart-bar-label">Minggu 1</div>
                </div>
                <div class="chart-bar-wrap">
                    <div class="chart-bar" style="height: 75%" data-value="60"></div>
                    <div class="chart-bar-label">Minggu 2</div>
                </div>
                <div class="chart-bar-wrap">
                    <div class="chart-bar" style="height: 55%" data-value="44"></div>
                    <div class="chart-bar-label">Minggu 3</div>
                </div>
                <div class="chart-bar-wrap">
                    <div class="chart-bar" style="height: 35%" data-value="28"></div>
                    <div class="chart-bar-label">Minggu 4</div>
                </div>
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
                        <h4>Berita baru ditambahkan</h4>
                        <p>{{ $data['last_berita']?->judul ?? 'Belum ada' }}</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon green"><i class="fas fa-image"></i></div>
                    <div class="activity-info">
                        <h4>Total galeri</h4>
                        <p>{{ $data['galeri'] }} foto</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon orange"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="activity-info">
                        <h4>Total guru</h4>
                        <p>{{ $data['guru'] }} guru</p>
                    </div>
                </div>
                <div class="activity-item">
                    <div class="activity-icon purple"><i class="fas fa-envelope"></i></div>
                    <div class="activity-info">
                        <h4>Pesan baru</h4>
                        <p>{{ $data['pesan_baru'] }} pesan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
