@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Semua Berita Sekolah</h3>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 80px">Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($berita as $item)
                        <tr>
                            <td><img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="table-thumb" loading="lazy" /></td>
                            <td class="cell-title"><strong>{{ $item->judul }}</strong></td>
                            <td><span class="status-badge info">{{ $item->kategori_label }}</span></td>
                            <td>{{ $item->tanggal_label }}</td>
                            <td>
                                <span class="status-badge {{ $item->status === 'published' ? 'success' : 'warning' }}">
                                    {{ $item->status === 'published' ? 'PUBLISHED' : 'DRAFT' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="5">Belum ada berita</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $berita])
    </div>
@endsection
