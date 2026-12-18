@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Profil Ekstrakurikuler</h3>
            <a href="{{ route('ekskul.show', $ekskul->slug) }}" target="_blank" rel="noopener" class="status-badge info" style="text-decoration: none">
                Lihat Halaman Publik <i class="fas fa-arrow-up-right-from-square" style="font-size: 10px"></i>
            </a>
        </div>

        <form action="{{ route('ekskul.profil.update') }}" method="POST" enctype="multipart/form-data" style="max-width: 720px">
            @csrf
            @method('PUT')

            <div class="ekskul-photo-row">
                <div class="ekskul-photo {{ $ekskul->logo_gelap ? 'ekskul-photo-dark' : '' }}">
                    <img src="{{ $ekskul->gambar_url }}" alt="{{ $ekskul->nama }}" />
                </div>
                <div class="profile-photo-field">
                    <div class="admin-form-group" style="margin-bottom: 0">
                        <label for="ekskulGambarFile">Ganti Foto / Logo Ekskul</label>
                        <input type="file" id="ekskulGambarFile" name="gambar_file" accept="image/jpeg,image/png,image/webp" data-preview="ekskulGambarPreview" />
                        <span class="form-hint">Format JPG, PNG, atau WEBP. Maksimal 5 MB dan otomatis dikompres. Foto ini tampil sebagai logo di banner halaman ekskul. Gunakan PNG transparan atau latar polos agar logo tampil rapi. Biarkan kosong jika tidak ingin mengganti foto.</span>
                    </div>
                    <div id="ekskulGambarPreview"></div>
                </div>
            </div>

            <hr class="profile-divider" />

            <h4 class="ekskul-form-title"><i class="fas fa-id-card"></i> Identitas Ekskul</h4>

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
                <label for="ekskulDeskripsi">Deskripsi (Tentang Ekskul)</label>
                <textarea id="ekskulDeskripsi" name="deskripsi" rows="5" maxlength="2000" required>{{ old('deskripsi', $ekskul->deskripsi) }}</textarea>
                <span class="form-hint">Tampil di bagian "Tentang Ekskul" halaman detail dan di kartu daftar ekskul.</span>
            </div>

            <h4 class="ekskul-form-title"><i class="fas fa-circle-info"></i> Info Ekskul (Sidebar Publik)</h4>

            <div class="ekskul-form-grid">
                <div class="admin-form-group">
                    <label for="ekskulPembina">Pembina</label>
                    <input
                        type="text"
                        id="ekskulPembina"
                        name="pembina"
                        value="{{ old('pembina', $ekskul->pembina ?? \App\Models\Ekskul::DEFAULT_PEMBINA) }}"
                        placeholder="Tim Kesiswaan"
                        maxlength="150"
                    />
                </div>
                <div class="admin-form-group">
                    <label for="ekskulJadwal">Jadwal Latihan</label>
                    <input
                        type="text"
                        id="ekskulJadwal"
                        name="jadwal"
                        value="{{ old('jadwal', $ekskul->jadwal ?? \App\Models\Ekskul::DEFAULT_JADWAL) }}"
                        placeholder="Contoh: Setiap Jumat, 14.00 - 16.00"
                        maxlength="150"
                    />
                </div>
            </div>
            <div class="ekskul-form-grid">
                <div class="admin-form-group">
                    <label for="ekskulStatus">Status Pendaftaran</label>
                    <select id="ekskulStatus" name="status_pendaftaran" required>
                        @foreach ($statusOptions as $status)
                            <option value="{{ $status }}" @selected(old('status_pendaftaran', $ekskul->status_tampil) === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="ekskulKontak">Link Pendaftaran / Kontak (opsional)</label>
                    <input
                        type="url"
                        id="ekskulKontak"
                        name="kontak_pendaftaran"
                        value="{{ old('kontak_pendaftaran', $ekskul->kontak_pendaftaran) }}"
                        placeholder="https://wa.me/6282114810277"
                        maxlength="255"
                    />
                    <span class="form-hint">Tombol "Daftar Sekarang" mengarah ke link ini. Kosongkan untuk mengarah ke halaman Kontak.</span>
                </div>
            </div>

            <h4 class="ekskul-form-title"><i class="fas fa-calendar-check"></i> Kegiatan Rutin</h4>

            <div class="admin-form-group">
                <label for="ekskulKegiatan">Daftar Kegiatan (satu poin per baris)</label>
                <textarea id="ekskulKegiatan" name="kegiatan_rutin" rows="4" maxlength="2000">{{ old('kegiatan_rutin', $ekskul->kegiatan_rutin ?? implode("\n", \App\Models\Ekskul::DEFAULT_KEGIATAN)) }}</textarea>
                <span class="form-hint">Setiap baris tampil sebagai poin di bagian "Kegiatan Rutin" halaman publik. Kosongkan untuk memakai daftar bawaan.</span>
            </div>

            <h4 class="ekskul-form-title"><i class="fas fa-trophy"></i> Prestasi &amp; Pencapaian</h4>

            <div class="admin-form-group">
                <label for="ekskulPrestasi">Daftar Prestasi (satu poin per baris)</label>
                <textarea id="ekskulPrestasi" name="prestasi" rows="4" maxlength="2000">{{ old('prestasi', $ekskul->prestasi ?? implode("\n", \App\Models\Ekskul::DEFAULT_PRESTASI)) }}</textarea>
                <span class="form-hint">Tampil di bagian "Prestasi &amp; Pencapaian" halaman publik. Kosongkan untuk memakai daftar bawaan.</span>
            </div>

            <h4 class="ekskul-form-title"><i class="fas fa-lightbulb"></i> Manfaat Ikut Ekskul</h4>

            <div class="admin-form-group">
                <label for="ekskulManfaat">Daftar Manfaat (satu manfaat per baris)</label>
                <textarea id="ekskulManfaat" name="manfaat" rows="3" maxlength="1000">{{ old('manfaat', $ekskul->manfaat ?? implode("\n", \App\Models\Ekskul::DEFAULT_MANFAAT)) }}</textarea>
                <span class="form-hint">Tampil sebagai badge di bagian "Manfaat Ikut Ekskul". Kosongkan untuk memakai daftar bawaan.</span>
            </div>

            <h4 class="ekskul-form-title"><i class="fas fa-image"></i> Foto / Logo</h4>

            <div class="admin-form-group">
                <label for="ekskulGambar">Path Gambar Manual (opsional)</label>
                <input type="text" id="ekskulGambar" name="gambar" value="{{ old('gambar', $ekskul->gambar) }}" placeholder="images/ekskul/english-club.png" maxlength="255" />
                <span class="form-hint">Kosongkan untuk memakai gambar bawaan jika tidak mengunggah file. Foto kegiatan lain bisa diunggah di menu Galeri Foto.</span>
            </div>

            <button type="submit" class="admin-submit-btn" style="background: #0f766e">
                <i class="fas fa-save"></i> Simpan Profil Ekskul
            </button>
        </form>
    </div>
@endsection
