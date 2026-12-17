@extends('layouts.dashboard')

@section('content')
    @php
        $sejarah = old('sejarah', $tentang->sejarah ?? []);
        $fasilitas = old('fasilitas', $tentang->fasilitas ?? []);
        $struktur = old('struktur', $tentang->struktur ?? []);
    @endphp

    <form action="{{ route('admin.tentang.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fas fa-school" style="color: #3b82f6; margin-right: 8px"></i> Profil Sekolah</h3>
            </div>

            <div class="admin-form-group">
                <label for="tentangJudul">Judul Bagian</label>
                <input type="text" id="tentangJudul" name="judul" value="{{ old('judul', $tentang->judul) }}" maxlength="150" required />
            </div>

            <div class="admin-form-group">
                <label for="tentangParagraf">Teks Tentang Sekolah</label>
                <textarea id="tentangParagraf" name="paragraf" rows="8" maxlength="10000" required>{{ old('paragraf', $tentang->paragraf) }}</textarea>
                <span class="form-hint">Pisahkan antar paragraf dengan satu baris kosong.</span>
            </div>

            <div class="admin-form-group">
                <label for="tentangGambarFile">Foto Sekolah</label>
                <input type="file" id="tentangGambarFile" name="gambar_file" accept="image/*" data-preview="tentangGambarPreview" />
                <span class="form-hint">Atau isi path manual:</span>
                <input type="text" id="tentangGambar" name="gambar" value="{{ old('gambar', $tentang->gambar) }}" placeholder="images/hero-1.jpg" maxlength="255" />
                <div id="tentangGambarPreview">
                    @if ($tentang->gambar)
                        <img src="{{ $tentang->gambar_url }}" alt="Preview foto" class="preview-image" />
                    @endif
                </div>
            </div>

            <div class="admin-form-group">
                <label for="tentangVisi">Visi</label>
                <textarea id="tentangVisi" name="visi" rows="3" maxlength="2000" required>{{ old('visi', $tentang->visi) }}</textarea>
            </div>

            <div class="admin-form-group">
                <label for="tentangMisi">Misi</label>
                <textarea id="tentangMisi" name="misi" rows="6" maxlength="5000" placeholder="Satu poin per baris">{{ old('misi', implode("\n", $tentang->misi ?? [])) }}</textarea>
                <span class="form-hint">Tulis satu poin misi per baris.</span>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fas fa-user-tie" style="color: #f59e0b; margin-right: 8px"></i> Foto Sambutan Kepala Sekolah</h3>
            </div>

            <div class="admin-form-group">
                <label for="tentangFotoKepsekFile">Ganti Foto Kepala Sekolah</label>
                <input type="file" id="tentangFotoKepsekFile" name="foto_kepsek_file" accept="image/*" data-preview="tentangFotoKepsekPreview" />
                <span class="form-hint">Foto ini tampil pada bagian "Sambutan Kepala Sekolah" di halaman beranda. Rasio yang disarankan 3:4 (contoh 600 x 800 px).</span>
                <span class="form-hint">Atau isi path manual:</span>
                <input type="text" id="tentangFotoKepsek" name="foto_kepsek" value="{{ old('foto_kepsek', $tentang->foto_kepsek) }}" placeholder="images/kepala-sekolah.jpg" maxlength="255" />
                <div id="tentangFotoKepsekPreview">
                    <img src="{{ $tentang->foto_kepsek_url }}" alt="Preview foto kepala sekolah" class="preview-image" />
                </div>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fas fa-timeline" style="color: #f97316; margin-right: 8px"></i> Sejarah Singkat</h3>
            </div>

            <div data-repeater>
                <div data-repeater-items>
                    @foreach ($sejarah as $index => $item)
                        <div class="repeater-row" data-repeater-row>
                            <div class="repeater-grid" style="grid-template-columns: 120px 1fr">
                                <div class="admin-form-group">
                                    <label>Tahun</label>
                                    <input type="text" name="sejarah[{{ $index }}][tahun]" value="{{ $item['tahun'] ?? '' }}" maxlength="10" placeholder="2024" />
                                </div>
                                <div class="admin-form-group">
                                    <label>Judul</label>
                                    <input type="text" name="sejarah[{{ $index }}][judul]" value="{{ $item['judul'] ?? '' }}" maxlength="150" placeholder="Nama peristiwa" />
                                </div>
                            </div>
                            <div class="admin-form-group">
                                <label>Deskripsi</label>
                                <textarea name="sejarah[{{ $index }}][deskripsi]" rows="2" maxlength="1000" placeholder="Penjelasan singkat">{{ $item['deskripsi'] ?? '' }}</textarea>
                            </div>
                            <button type="button" class="admin-btn-del repeater-remove" data-repeater-remove title="Hapus baris">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <template data-repeater-template>
                    <div class="repeater-row" data-repeater-row>
                        <div class="repeater-grid" style="grid-template-columns: 120px 1fr">
                            <div class="admin-form-group">
                                <label>Tahun</label>
                                <input type="text" name="sejarah[][tahun]" maxlength="10" placeholder="2024" />
                            </div>
                            <div class="admin-form-group">
                                <label>Judul</label>
                                <input type="text" name="sejarah[][judul]" maxlength="150" placeholder="Nama peristiwa" />
                            </div>
                        </div>
                        <div class="admin-form-group">
                            <label>Deskripsi</label>
                            <textarea name="sejarah[][deskripsi]" rows="2" maxlength="1000" placeholder="Penjelasan singkat"></textarea>
                        </div>
                        <button type="button" class="admin-btn-del repeater-remove" data-repeater-remove title="Hapus baris">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </template>

                <button type="button" class="admin-add-row" data-repeater-add>
                    <i class="fas fa-plus"></i> Tambah Sejarah
                </button>
            </div>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fas fa-building" style="color: #22c55e; margin-right: 8px"></i> Fasilitas</h3>
            </div>

            <div data-repeater>
                <div data-repeater-items>
                    @foreach ($fasilitas as $index => $item)
                        <div class="repeater-row" data-repeater-row>
                            <div class="repeater-grid" style="grid-template-columns: 1fr 170px 90px">
                                <div class="admin-form-group">
                                    <label>Nama Fasilitas</label>
                                    <input type="text" name="fasilitas[{{ $index }}][nama]" value="{{ $item['nama'] ?? '' }}" maxlength="100" placeholder="Lab Komputer" />
                                </div>
                                <div class="admin-form-group">
                                    <label>Ikon Font Awesome</label>
                                    <input type="text" name="fasilitas[{{ $index }}][icon]" value="{{ $item['icon'] ?? 'fa-school' }}" maxlength="50" placeholder="fa-school" />
                                </div>
                                <div class="admin-form-group">
                                    <label>Warna</label>
                                    <input type="color" name="fasilitas[{{ $index }}][warna]" value="{{ $item['warna'] ?? '#3b82f6' }}" />
                                </div>
                            </div>
                            <button type="button" class="admin-btn-del repeater-remove" data-repeater-remove title="Hapus baris">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <template data-repeater-template>
                    <div class="repeater-row" data-repeater-row>
                        <div class="repeater-grid" style="grid-template-columns: 1fr 170px 90px">
                            <div class="admin-form-group">
                                <label>Nama Fasilitas</label>
                                <input type="text" name="fasilitas[][nama]" maxlength="100" placeholder="Lab Komputer" />
                            </div>
                            <div class="admin-form-group">
                                <label>Ikon Font Awesome</label>
                                <input type="text" name="fasilitas[][icon]" value="fa-school" maxlength="50" placeholder="fa-school" />
                            </div>
                            <div class="admin-form-group">
                                <label>Warna</label>
                                <input type="color" name="fasilitas[][warna]" value="#3b82f6" />
                            </div>
                        </div>
                        <button type="button" class="admin-btn-del repeater-remove" data-repeater-remove title="Hapus baris">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </template>

                <button type="button" class="admin-add-row" data-repeater-add>
                    <i class="fas fa-plus"></i> Tambah Fasilitas
                </button>
            </div>
            <p class="form-hint" style="margin-top: 10px">
                Contoh ikon: <code>fa-school</code>, <code>fa-laptop-code</code>, <code>fa-book-reader</code>,
                <code>fa-mosque</code>, <code>fa-basketball-ball</code>, <code>fa-bed</code>,
                <code>fa-utensils</code>, <code>fa-briefcase</code>.
                Daftar lengkap bisa dilihat di fontawesome.com/icons.
            </p>
        </div>

        <div class="admin-card">
            <div class="admin-card-header">
                <h3><i class="fas fa-sitemap" style="color: #a855f7; margin-right: 8px"></i> Struktur Organisasi</h3>
            </div>

            <div data-repeater>
                <div data-repeater-items>
                    @foreach ($struktur as $index => $item)
                        <div class="repeater-row" data-repeater-row>
                            <div class="repeater-grid" style="grid-template-columns: 90px 1fr 1fr 90px">
                                <div class="admin-form-group">
                                    <label>Inisial</label>
                                    <input type="text" name="struktur[{{ $index }}][inisial]" value="{{ $item['inisial'] ?? '' }}" maxlength="4" placeholder="KS" />
                                </div>
                                <div class="admin-form-group">
                                    <label>Jabatan</label>
                                    <input type="text" name="struktur[{{ $index }}][jabatan]" value="{{ $item['jabatan'] ?? '' }}" maxlength="100" placeholder="Kepala Sekolah" />
                                </div>
                                <div class="admin-form-group">
                                    <label>Keterangan</label>
                                    <input type="text" name="struktur[{{ $index }}][keterangan]" value="{{ $item['keterangan'] ?? '' }}" maxlength="150" placeholder="Pimpinan tertinggi sekolah" />
                                </div>
                                <div class="admin-form-group">
                                    <label>Warna</label>
                                    <input type="color" name="struktur[{{ $index }}][warna]" value="{{ $item['warna'] ?? '#1e3a8a' }}" />
                                </div>
                            </div>
                            <button type="button" class="admin-btn-del repeater-remove" data-repeater-remove title="Hapus baris">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    @endforeach
                </div>

                <template data-repeater-template>
                    <div class="repeater-row" data-repeater-row>
                        <div class="repeater-grid" style="grid-template-columns: 90px 1fr 1fr 90px">
                            <div class="admin-form-group">
                                <label>Inisial</label>
                                <input type="text" name="struktur[][inisial]" maxlength="4" placeholder="KS" />
                            </div>
                            <div class="admin-form-group">
                                <label>Jabatan</label>
                                <input type="text" name="struktur[][jabatan]" maxlength="100" placeholder="Kepala Sekolah" />
                            </div>
                            <div class="admin-form-group">
                                <label>Keterangan</label>
                                <input type="text" name="struktur[][keterangan]" maxlength="150" placeholder="Pimpinan tertinggi sekolah" />
                            </div>
                            <div class="admin-form-group">
                                <label>Warna</label>
                                <input type="color" name="struktur[][warna]" value="#1e3a8a" />
                            </div>
                        </div>
                        <button type="button" class="admin-btn-del repeater-remove" data-repeater-remove title="Hapus baris">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </template>

                <button type="button" class="admin-add-row" data-repeater-add>
                    <i class="fas fa-plus"></i> Tambah Struktur
                </button>
            </div>
        </div>

        <div class="admin-card">
            <button type="submit" class="admin-submit-btn">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </div>
    </form>
@endsection
