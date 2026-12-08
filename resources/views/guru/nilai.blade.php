@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('guru.nilai.update', $editing) : route('guru.nilai.store');
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Nilai Siswa</h3>
            <a href="{{ route('guru.nilai.index', ['create' => 1]) }}" class="admin-add-btn" style="background: #15803d">
                <i class="fas fa-plus"></i> Input Nilai
            </a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>NIS</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Mapel</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th>Nilai Akhir</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($nilai as $item)
                        <tr>
                            <td>{{ $item->siswa?->nis ?? '-' }}</td>
                            <td><strong>{{ $item->siswa?->nama ?? '-' }}</strong></td>
                            <td>{{ $item->siswa?->kelas ?? '-' }}</td>
                            <td>{{ $item->mapel }}</td>
                            <td>{{ $item->tugas }}</td>
                            <td>{{ $item->uts }}</td>
                            <td>{{ $item->uas }}</td>
                            <td><span class="status-badge {{ $item->status_warna }}">{{ $item->nilai_akhir }}</span></td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('guru.nilai.index', ['edit' => $item->id]) }}" class="admin-btn-edit" title="Edit nilai">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('guru.nilai.destroy', $item) }}" method="POST" data-confirm="Yakin hapus nilai ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus nilai"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="9">Belum ada nilai</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $nilai])
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalNilai" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Nilai' : 'Input Nilai' }}</h2>
            <form action="{{ $formAction }}" method="POST">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif
                <input type="hidden" name="semester" value="{{ old('semester', $editing?->semester ?? 'Ganjil') }}" />

                <div class="admin-form-group">
                    <label for="nilaiSiswa">Pilih Siswa</label>
                    <select id="nilaiSiswa" name="siswa_id" required>
                        <option value="">-- Pilih Siswa --</option>
                        @foreach ($siswa as $s)
                            <option value="{{ $s->id }}" @selected((string) old('siswa_id', $editing?->siswa_id) === (string) $s->id)>
                                {{ $s->nis }} - {{ $s->nama }} ({{ $s->kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="nilaiMapel">Mata Pelajaran</label>
                    <input type="text" id="nilaiMapel" name="mapel" value="{{ old('mapel', $editing?->mapel) }}" placeholder="cth: Informatika" maxlength="100" required />
                </div>
                <div class="admin-form-group">
                    <label for="nilaiTugas">Nilai Tugas (0-100)</label>
                    <input type="number" id="nilaiTugas" name="tugas" value="{{ old('tugas', $editing?->tugas) }}" min="0" max="100" required />
                </div>
                <div class="admin-form-group">
                    <label for="nilaiUts">Nilai UTS (0-100)</label>
                    <input type="number" id="nilaiUts" name="uts" value="{{ old('uts', $editing?->uts) }}" min="0" max="100" required />
                </div>
                <div class="admin-form-group">
                    <label for="nilaiUas">Nilai UAS (0-100)</label>
                    <input type="number" id="nilaiUas" name="uas" value="{{ old('uas', $editing?->uas) }}" min="0" max="100" required />
                </div>
                <button type="submit" class="admin-submit-btn" style="background: #15803d">
                    <i class="fas fa-save"></i> Simpan Nilai
                </button>
            </form>
        </div>
    </div>
@endsection
