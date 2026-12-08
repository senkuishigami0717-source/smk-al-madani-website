@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('guru.absensi.update', $editing) : route('guru.absensi.store');
        $tanggalValue = old('tanggal', $editing?->tanggal?->toDateString() ?? now()->toDateString());
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Absensi Siswa Hari Ini</h3>
            <a href="{{ route('guru.absensi.index', ['create' => 1]) }}" class="admin-add-btn" style="background: #15803d">
                <i class="fas fa-plus"></i> Tandai Absensi
            </a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($absensi as $item)
                        <tr>
                            <td>{{ $item->tanggal?->translatedFormat('d F Y') }}</td>
                            <td>{{ $item->siswa?->nis ?? '-' }}</td>
                            <td>{{ $item->siswa?->nama ?? '-' }}</td>
                            <td>{{ $item->siswa?->kelas ?? '-' }}</td>
                            <td><span class="status-badge {{ $item->status_warna }}">{{ strtoupper($item->status) }}</span></td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('guru.absensi.index', ['edit' => $item->id]) }}" class="admin-btn-edit" title="Edit absensi">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.absensi.destroy', $item) }}" method="POST" data-confirm="Yakin hapus absensi ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus absensi"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="6">Belum ada absensi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $absensi])
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalAbsensi" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Absensi' : 'Tandai Absensi' }}</h2>
            <form action="{{ $formAction }}" method="POST">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="admin-form-group">
                    <label for="absensiSiswa">Pilih Siswa</label>
                    <select id="absensiSiswa" name="siswa_id" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}" @selected((string) old('siswa_id', $editing?->siswa_id) === (string) $s->id)>
                                {{ $s->nis }} - {{ $s->nama }} ({{ $s->kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="absensiTanggal">Tanggal</label>
                    <input type="date" id="absensiTanggal" name="tanggal" value="{{ $tanggalValue }}" required />
                </div>
                <div class="admin-form-group">
                    <label for="absensiStatus">Status</label>
                    <select id="absensiStatus" name="status" required>
                        @foreach (['hadir' => 'Hadir', 'izin' => 'Izin', 'sakit' => 'Sakit', 'alpha' => 'Alpha'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status', $editing?->status ?? 'hadir') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="admin-submit-btn" style="background: #15803d">
                    <i class="fas fa-save"></i> Simpan Absensi
                </button>
            </form>
        </div>
    </div>
@endsection
