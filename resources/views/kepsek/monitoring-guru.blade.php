@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Monitoring Aktivitas Guru</h3>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama Guru</th>
                        <th>Jabatan</th>
                        <th>Nilai Diinput</th>
                        <th>Absensi Diinput</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($guru as $item)
                        @php
                            $aktif = $item->nilais_count > 0 || $item->absensis_count > 0;
                        @endphp
                        <tr>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td>{{ $item->jabatan ?: '-' }}</td>
                            <td><span class="status-badge info">{{ $item->nilais_count }}</span></td>
                            <td><span class="status-badge info">{{ $item->absensis_count }}</span></td>
                            <td>
                                <span class="status-badge {{ $aktif ? 'success' : 'warning' }}">
                                    {{ $aktif ? 'AKTIF' : 'PASIF' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="5">Belum ada data guru</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
