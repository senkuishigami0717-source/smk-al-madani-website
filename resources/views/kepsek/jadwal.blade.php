@extends('layouts.dashboard')

@section('content')
    <div class="admin-stats">
        <div class="stat-box">
            <div class="stat-icon blue"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-value">{{ $totalJadwal }}</div>
            <div class="stat-label">Total Jadwal</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon green"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="stat-value">{{ $totalGuru }}</div>
            <div class="stat-label">Guru Terjadwal</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon orange"><i class="fas fa-calendar-day"></i></div>
            <div class="stat-value">{{ $totalHariIni }}</div>
            <div class="stat-label">Jadwal Hari Ini</div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Jadwal Mengajar Seluruh Guru</h3>
        </div>

        <form class="admin-filter-form" action="{{ route('kepsek.jadwal.index') }}" method="GET">
            <select name="guru_email" aria-label="Filter guru">
                <option value="">Semua Guru</option>
                @foreach ($guru as $item)
                    <option value="{{ $item->email }}" @selected($filterGuru === $item->email)>{{ $item->nama }}</option>
                @endforeach
            </select>
            <select name="hari" aria-label="Filter hari">
                <option value="">Semua Hari</option>
                @foreach ($hariOptions as $hari)
                    <option value="{{ $hari }}" @selected($filterHari === $hari)>{{ $hari }}</option>
                @endforeach
            </select>
            <button type="submit"><i class="fas fa-search"></i> Tampilkan</button>
        </form>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Guru</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kelas</th>
                        <th>Mata Pelajaran</th>
                        <th>Ruangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal as $item)
                        <tr>
                            <td>
                                <strong>{{ $item->guru?->nama ?? 'Akun guru tidak ditemukan' }}</strong>
                                <div class="cell-muted">{{ $item->guru_email }}</div>
                            </td>
                            <td><span class="status-badge info">{{ $item->hari }}</span></td>
                            <td>{{ $item->jam }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->mapel }}</td>
                            <td>{{ $item->ruang ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="6">Belum ada jadwal pelajaran</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $jadwal])
    </div>
@endsection
