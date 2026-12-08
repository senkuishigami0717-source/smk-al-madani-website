@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('admin.siswa.update', $editing) : route('admin.siswa.store');
        $kelasOptions = ['X PPLG 1', 'X PPLG 2', 'XI PPLG 1', 'XI PPLG 2', 'XII PPLG 1', 'XII PPLG 2', 'X MPLB 1', 'XI MPLB 1', 'XII MPLB 1', 'X PH 1', 'XI PH 1', 'XII PH 1'];
        $jurusanOptions = ['PPLG' => 'PPLG - Pengembangan Perangkat Lunak dan Gim', 'MPLB' => 'MPLB - Manajemen Perkantoran dan Layanan Bisnis', 'PH' => 'PH - Perhotelan'];
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Siswa</h3>
            <a href="{{ route('admin.siswa.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah Siswa
            </a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>JK</th>
                        <th style="width: 120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        <tr>
                            <td>{{ $item->nis }}</td>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td>{{ $item->kelas }}</td>
                            <td><span class="status-badge info">{{ $item->jurusan }}</span></td>
                            <td>{{ $item->jenis_kelamin_label }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.siswa.index', ['edit' => $item->id]) }}" class="admin-btn-edit" title="Edit siswa">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.siswa.destroy', $item) }}" method="POST" data-confirm="Yakin hapus data siswa ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus siswa"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="6">Belum ada siswa</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $siswa])
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalSiswa" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Siswa' : 'Tambah Siswa' }}</h2>
            <form action="{{ $formAction }}" method="POST">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="admin-form-group">
                    <label for="siswaNis">NIS (Nomor Induk Siswa)</label>
                    <input type="text" id="siswaNis" name="nis" value="{{ old('nis', $editing?->nis) }}" placeholder="cth: 2024009" maxlength="30" required />
                </div>
                <div class="admin-form-group">
                    <label for="siswaNama">Nama Lengkap</label>
                    <input type="text" id="siswaNama" name="nama" value="{{ old('nama', $editing?->nama) }}" maxlength="150" required />
                </div>
                <div class="admin-form-group">
                    <label for="siswaKelas">Kelas</label>
                    <select id="siswaKelas" name="kelas" required>
                        @foreach ($kelasOptions as $kelas)
                            <option value="{{ $kelas }}" @selected(old('kelas', $editing?->kelas ?? 'X PPLG 1') === $kelas)>{{ $kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="siswaJurusan">Jurusan</label>
                    <select id="siswaJurusan" name="jurusan" required>
                        @foreach ($jurusanOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('jurusan', $editing?->jurusan ?? 'PPLG') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="siswaJK">Jenis Kelamin</label>
                    <select id="siswaJK" name="jenis_kelamin" required>
                        <option value="L" @selected(old('jenis_kelamin', $editing?->jenis_kelamin ?? 'L') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin', $editing?->jenis_kelamin) === 'P')>Perempuan</option>
                    </select>
                </div>
                <button type="submit" class="admin-submit-btn">
                    <i class="fas fa-save"></i> Simpan Siswa
                </button>
            </form>
        </div>
    </div>
@endsection
