@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Rekap Kehadiran Siswa</h3>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Hadir</th>
                        <th>Izin</th>
                        <th>Sakit</th>
                        <th>Alpha</th>
                        <th>% Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        @php
                            $persen = $item->persentase_hadir;
                            $warna = $persen >= 90 ? 'success' : ($persen >= 75 ? 'warning' : 'danger');
                        @endphp
                        <tr>
                            <td>{{ $item->nis }}</td>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->absensis_hadir_count }}</td>
                            <td>{{ $item->absensis_izin_count }}</td>
                            <td>{{ $item->absensis_sakit_count }}</td>
                            <td>{{ $item->absensis_alpha_count }}</td>
                            <td><span class="status-badge {{ $warna }}">{{ $persen }}%</span></td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="8">Belum ada data siswa</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $siswa])
    </div>
@endsection
