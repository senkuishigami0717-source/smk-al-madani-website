@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Profil Ekstrakurikuler</h3>
            <a href="{{ route('ekskul.show', $ekskul->slug) }}" target="_blank" rel="noopener" class="status-badge info" style="text-decoration: none">
                Lihat Halaman Publik <i class="fas fa-arrow-up-right-from-square" style="font-size: 10px"></i>
            </a>
        </div>

        <form action="{{ route('ekskul.profil.update') }}" method="POST" enctype="multipart/form-data" style="max-width: 680px">
            @csrf
            @method('PUT')

            <div class="ekskul-photo-row">
                <div class="ekskul-photo">
                    <img src="{{ $ekskul->gambar_url }}" alt="{{ $ekskul->nama }}" />
                </div>
                <div class="profile-photo-field">
                    <div class="admin-form-group" style="margin-bottom: 0">
                        <label for="ekskulGambarFile">Ganti Foto / Logo Ekskul</label>
                        <input type="file" id="ekskulGambarFile" name="gambar_file" accept="image/jpeg,image/png,image/webp" data-preview="ekskulGambarPreview" />
                        <span class="form-hint">Format JPG, PNG, atau WEBP. Maksimal 5 MB dan otomatis dikompres. Biarkan kosong jika tidak ingin mengganti foto.</span>
                    </div>
                    <div id="ekskulGambarPreview"></div>
                </div>
            </div>

            <hr class="profile-divider" />

            <div class="admin-form-group">
                <label for="ekskulNama">Nama Ekskul</label>
                <input type="text" id="ekskulNama" name="nama" value="{{ old('nama', $ekskul->nama) }}" maxlength="150" required />
            </div>
            <div class="admin-form-group">
                <label for="ekskulKategori">Kategori</label>
                <select id="ekskulKategori" name="kategori" required>
                    @foreach ($kategoriOptions as $kategori)
                        <option value="{{ $kategori }}" @selected(old('kategori', $ekskul->kategori) === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="admin-form-group">
                <label for="ekskulDeskripsi">Deskripsi</label>
                <textarea id="ekskulDeskripsi" name="deskripsi" rows="5" maxlength="2000" required>{{ old('deskripsi', $ekskul->deskripsi) }}</textarea>
                <span class="form-hint">Tampil di halaman daftar dan detail ekstrakurikuler.</span>
            </div>
            <div class="admin-form-group">
                <label for="ekskulGambar">Path Gambar Manual (opsional)</label>
                <input type="text" id="ekskulGambar" name="gambar" value="{{ old('gambar', $ekskul->gambar) }}" placeholder="images/ekskul/english-club.png" maxlength="255" />
                <span class="form-hint">Kosongkan untuk memakai gambar bawaan jika tidak mengunggah file.</span>
            </div>

            <button type="submit" class="admin-submit-btn" style="background: #0f766e">
                <i class="fas fa-save"></i> Simpan Profil Ekskul
            </button>
        </form>
    </div>
@endsection
