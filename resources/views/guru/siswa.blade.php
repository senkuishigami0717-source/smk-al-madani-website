@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Data Siswa</h3>
        </div>

        <form action="{{ route('guru.siswa.index') }}" method="GET" class="admin-filter-form">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, NIS, atau kelas..." aria-label="Cari siswa" />
            <button type="submit"><i class="fas fa-search"></i> Cari</button>
            @if ($q !== '')
                <a href="{{ route('guru.siswa.index') }}" class="admin-btn-edit" title="Reset pencarian"><i class="fas fa-times"></i></a>
            @endif
        </form>

        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>JK</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        <tr>
                            <td>{{ $item->nis }}</td>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->jurusan }}</td>
                            <td>{{ $item->jenis_kelamin_label }}</td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="5">Belum ada data siswa</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $siswa])
    </div>
@endsection
