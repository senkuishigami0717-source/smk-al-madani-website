@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Kirim Pengumuman Sekolah</h3>
        </div>
        <form action="{{ route('kepsek.pengumuman.store') }}" method="POST" style="max-width: 600px">
            @csrf
            <div class="admin-form-group">
                <label for="kepJudul">Judul Pengumuman</label>
                <input type="text" id="kepJudul" name="judul" value="{{ old('judul') }}" maxlength="255" required />
            </div>
            <div class="admin-form-group">
                <label for="kepKategori">Kategori</label>
                <select id="kepKategori" name="kategori" required>
                    @foreach (['PENGUMUMAN' => 'Pengumuman', 'KEGIATAN' => 'Kegiatan', 'AKADEMIK' => 'Akademik'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('kategori', 'PENGUMUMAN') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="admin-form-group">
                <label for="kepIsi">Isi Pengumuman</label>
                <textarea id="kepIsi" name="isi" rows="6" maxlength="10000" required>{{ old('isi') }}</textarea>
            </div>
            <button type="submit" class="admin-submit-btn btn-kepsek">
                <i class="fas fa-paper-plane"></i> Kirim Pengumuman
            </button>
        </form>
    </div>
@endsection
