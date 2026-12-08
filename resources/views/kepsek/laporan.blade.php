@extends('layouts.dashboard')

@section('content')
    <div class="admin-stats" style="margin-bottom: 24px">
        <div class="stat-box">
            <div class="stat-icon blue"><i class="fas fa-chart-line"></i></div>
            <div class="stat-value">{{ $stats['rata'] }}</div>
            <div class="stat-label">Rata-rata Sekolah</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon green"><i class="fas fa-arrow-up"></i></div>
            <div class="stat-value">{{ $stats['tertinggi'] }}</div>
            <div class="stat-label">Nilai Tertinggi</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon orange"><i class="fas fa-arrow-down"></i></div>
            <div class="stat-value">{{ $stats['terendah'] }}</div>
            <div class="stat-label">Nilai Terendah</div>
        </div>
        <div class="stat-box">
            <div class="stat-icon purple"><i class="fas fa-edit"></i></div>
            <div class="stat-value">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Nilai</div>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Nilai Seluruh Siswa</h3>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Mapel</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($nilai as $item)
                        <tr>
                            <td>{{ $item->siswa?->nis ?? '-' }}</td>
                            <td><strong>{{ $item->siswa?->nama ?? '-' }}</strong></td>
                            <td>{{ $item->siswa?->kelas ?? '-' }}</td>
                            <td><span class="status-badge info">{{ $item->siswa?->jurusan ?? '-' }}</span></td>
                            <td>{{ $item->mapel }}</td>
                            <td>{{ $item->tugas }}</td>
                            <td>{{ $item->uts }}</td>
                            <td>{{ $item->uas }}</td>
                            <td><span class="status-badge {{ $item->status_warna }}">{{ $item->nilai_akhir }}</span></td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="9">Belum ada data nilai</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $nilai])
    </div>
@endsection
