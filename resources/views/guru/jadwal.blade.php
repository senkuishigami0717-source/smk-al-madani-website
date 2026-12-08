@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Jadwal Mengajar Mingguan</h3>
            <span class="status-badge success"><i class="fas fa-calendar-day"></i> Hari ini: {{ $hariIni }}</span>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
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
                                <span class="status-badge {{ $item->hari === $hariIni ? 'success' : 'info' }}">{{ $item->hari }}</span>
                            </td>
                            <td>{{ $item->jam }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->mapel }}</td>
                            <td>{{ $item->ruang ?: '-' }}</td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="5">Belum ada jadwal. Hubungi admin untuk mengisi jadwal mengajar.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
