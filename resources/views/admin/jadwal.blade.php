@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('admin.jadwal.update', $editing) : route('admin.jadwal.store');
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Jadwal Pelajaran</h3>
            <a href="{{ route('admin.jadwal.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah Jadwal
            </a>
        </div>

        <form class="admin-filter-form" action="{{ route('admin.jadwal.index') }}" method="GET">
            <select name="guru_email" aria-label="Filter guru">
                <option value="">Semua Guru</option>
                @foreach ($guru as $item)
                    <option value="{{ $item->email }}" @selected($filterGuru === $item->email)>{{ $item->nama }}</option>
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
                        <th style="width: 120px">Aksi</th>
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
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.jadwal.index', ['edit' => $item->id]) }}" class="admin-btn-edit" title="Edit jadwal">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.jadwal.destroy', $item) }}" method="POST" data-confirm="Yakin hapus jadwal {{ $item->mapel }} di {{ $item->kelas }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus jadwal"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="7">Belum ada jadwal pelajaran</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $jadwal])
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalJadwal" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Jadwal Pelajaran' : 'Tambah Jadwal Pelajaran' }}</h2>

            @if ($guru->isEmpty())
                <p class="form-hint">
                    Belum ada akun guru. Buat akun guru terlebih dahulu di menu
                    <a href="{{ route('admin.pengguna.index', ['create' => 1]) }}">Kelola Pengguna</a>.
                </p>
            @else
                <form action="{{ $formAction }}" method="POST">
                    @csrf
                    @if ($editing)
                        @method('PUT')
                    @endif

                    <div class="admin-form-group">
                        <label for="jadwalGuru">Guru</label>
                        <select id="jadwalGuru" name="guru_email" required>
                            <option value="">-- Pilih Guru --</option>
                            @foreach ($guru as $item)
                                <option value="{{ $item->email }}" @selected(old('guru_email', $editing?->guru_email) === $item->email)>
                                    {{ $item->nama }}{{ $item->jabatan ? ' - '.$item->jabatan : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 0 16px">
                        <div class="admin-form-group">
                            <label for="jadwalHari">Hari</label>
                            <select id="jadwalHari" name="hari" required>
                                @foreach ($hariOptions as $hari)
                                    <option value="{{ $hari }}" @selected(old('hari', $editing?->hari ?? 'Senin') === $hari)>{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="admin-form-group">
                            <label for="jadwalKelas">Kelas</label>
                            <input type="text" id="jadwalKelas" name="kelas" value="{{ old('kelas', $editing?->kelas) }}" placeholder="cth: XI PPLG 1" maxlength="50" required />
                        </div>
                        <div class="admin-form-group">
                            <label for="jadwalJamMulai">Jam Mulai</label>
                            <input type="time" id="jadwalJamMulai" name="jam_mulai" value="{{ old('jam_mulai', $editing?->jam_mulai_input ?? '07:00') }}" required />
                        </div>
                        <div class="admin-form-group">
                            <label for="jadwalJamSelesai">Jam Selesai</label>
                            <input type="time" id="jadwalJamSelesai" name="jam_selesai" value="{{ old('jam_selesai', $editing?->jam_selesai_input ?? '08:30') }}" required />
                        </div>
                    </div>

                    <div class="admin-form-group">
                        <label for="jadwalMapel">Mata Pelajaran</label>
                        <input type="text" id="jadwalMapel" name="mapel" value="{{ old('mapel', $editing?->mapel) }}" placeholder="cth: Informatika" maxlength="150" required />
                    </div>

                    <div class="admin-form-group">
                        <label for="jadwalRuang">Ruangan</label>
                        <input type="text" id="jadwalRuang" name="ruang" value="{{ old('ruang', $editing?->ruang) }}" placeholder="cth: Lab Komputer" maxlength="100" />
                    </div>

                    <button type="submit" class="admin-submit-btn">
                        <i class="fas fa-save"></i> Simpan Jadwal
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
