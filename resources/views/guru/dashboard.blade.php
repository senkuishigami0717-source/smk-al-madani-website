@extends('layouts.dashboard')

@section('content')
    <div class="welcome-banner" style="background: linear-gradient(135deg, #15803d, #22c55e)">
        <div class="welcome-banner-content">
            <h2>Selamat mengajar, {{ auth()->user()->nama_depan }}!</h2>
            <p>Semoga harimu menyenangkan dan siswa-siswimu semakin pintar.</p>
        </div>
        <div class="welcome-emoji"><i class="fas fa-book-open"></i></div>
    </div>

    <div class="admin-stats">
        <div class="stat-box">
            <div class="stat-icon green"><i class="fas fa-users"></i></div>
            <div class="stat-value">{{ $data['siswa'] }}</div>
            <div class="stat-label">Siswa Diajar</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon blue"><i class="fas fa-edit"></i></div>
            <div class="stat-value">{{ $data['nilai'] }}</div>
            <div class="stat-label">Nilai Diinput</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon orange"><i class="fas fa-clipboard-check"></i></div>
            <div class="stat-value">{{ $data['kehadiran'] }}%</div>
            <div class="stat-label">Kehadiran</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon purple"><i class="fas fa-calendar-day"></i></div>
            <div class="stat-value">{{ $data['jadwal_hari_ini'] }}</div>
            <div class="stat-label">Jadwal Hari Ini</div>
        </div>
    </div>

    <div class="admin-grid">
        <div class="admin-card">
            <div class="admin-card-header">
                <h3>Jadwal Mengajar Hari Ini ({{ $hariIni }})</h3>
            </div>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Jam</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Ruangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($jadwalHariIni as $item)
                            <tr>
                                <td>{{ $item->jam }}</td>
                                <td>{{ $item->kelas }}</td>
                                <td>{{ $item->mapel }}</td>
                                <td>{{ $item->ruang ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr class="table-empty"><td colspan="4">Tidak ada jadwal mengajar hari ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3>Progress Pembelajaran</h3>
            </div>
            <div class="progress-list">
                <div class="progress-item">
                    <div class="progress-header">
                        <span>XI PPLG 1 - Informatika</span><span>85%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill green" style="width: 85%"></div>
                    </div>
                </div>
                <div class="progress-item">
                    <div class="progress-header">
                        <span>XII PPLG 2 - Pemweb</span><span>72%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill blue" style="width: 72%"></div>
                    </div>
                </div>
                <div class="progress-item">
                    <div class="progress-header">
                        <span>X MPLB 1 - Simdig</span><span>60%</span>
                    </div>
                    <div class="progress-track">
                        <div class="progress-fill orange" style="width: 60%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
