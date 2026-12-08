@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Edit Statistik Website</h3>
        </div>
        <form action="{{ route('admin.statistik.update') }}" method="POST" style="max-width: 600px">
            @csrf
            @method('PUT')

            <div class="admin-form-group">
                <label for="statSiswa"><i class="fas fa-users label-icon"></i> Jumlah Siswa</label>
                <input type="number" id="statSiswa" name="siswa" value="{{ old('siswa', $statistik->siswa) }}" min="0" required />
            </div>
            <div class="admin-form-group">
                <label for="statGuru"><i class="fas fa-chalkboard-teacher label-icon"></i> Jumlah Guru &amp; Staff</label>
                <input type="number" id="statGuru" name="guru" value="{{ old('guru', $statistik->guru) }}" min="0" required />
            </div>
            <div class="admin-form-group">
                <label for="statProgram"><i class="fas fa-book-open label-icon"></i> Jumlah Program Keahlian</label>
                <input type="number" id="statProgram" name="program" value="{{ old('program', $statistik->program) }}" min="0" required />
            </div>
            <div class="admin-form-group">
                <label for="statKelas"><i class="fas fa-school label-icon"></i> Jumlah Kelas</label>
                <input type="number" id="statKelas" name="kelas" value="{{ old('kelas', $statistik->kelas) }}" min="0" required />
            </div>
            <div class="admin-form-group">
                <label for="statPengunjung"><i class="fas fa-eye label-icon"></i> Pengunjung Bulan Ini</label>
                <input type="text" id="statPengunjung" name="pengunjung" value="{{ old('pengunjung', $statistik->pengunjung) }}" placeholder="cth: 1.2K" maxlength="20" required />
            </div>
            <button type="submit" class="admin-submit-btn">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
