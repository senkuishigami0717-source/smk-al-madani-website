@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Kirim Pengumuman ke Siswa</h3>
        </div>
        <form action="{{ route('guru.pengumuman.store') }}" method="POST" style="max-width: 600px">
            @csrf
            <div class="admin-form-group">
                <label for="pengJudul">Judul Pengumuman</label>
                <input type="text" id="pengJudul" name="judul" value="{{ old('judul') }}" maxlength="255" required />
            </div>
            <div class="admin-form-group">
                <label for="pengKelas">Untuk Kelas</label>
                <select id="pengKelas" name="kelas" required>
                    <option value="all" @selected(old('kelas') === 'all')>Semua Kelas</option>
                    @foreach ($kelasOptions as $kelas)
                        <option value="{{ $kelas }}" @selected(old('kelas') === $kelas)>{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="admin-form-group">
                <label for="pengIsi">Isi Pengumuman</label>
                <textarea id="pengIsi" name="isi" rows="5" maxlength="5000" required>{{ old('isi') }}</textarea>
            </div>
            <button type="submit" class="admin-submit-btn" style="background: #15803d">
                <i class="fas fa-paper-plane"></i> Kirim Pengumuman
            </button>
        </form>
    </div>
@endsection
