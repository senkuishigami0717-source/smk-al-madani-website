@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('admin.jurusan.update', $editing) : route('admin.jurusan.store');
        $listValue = fn (?array $items): string => implode("\n", $items ?? []);
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Program Keahlian</h3>
            <a href="{{ route('admin.jurusan.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah Jurusan
            </a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 70px">Logo</th>
                        <th>Program</th>
                        <th>Kode</th>
                        <th style="width: 90px">Urutan</th>
                        <th style="width: 120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jurusan as $item)
                        <tr>
                            <td><img src="{{ $item->logo_url }}" alt="{{ $item->nama }}" class="table-icon" loading="lazy" /></td>
                            <td>
                                <div>
                                    <strong>{{ $item->nama }}</strong>
                                    <div class="cell-muted">{{ $item->nama_lengkap }}</div>
                                </div>
                            </td>
                            <td class="cell-muted">{{ $item->kode ?: '-' }}</td>
                            <td>{{ $item->urutan }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.jurusan.index', ['edit' => $item->id]) }}" class="admin-btn-edit" title="Edit jurusan">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.jurusan.destroy', $item) }}" method="POST" data-confirm="Yakin hapus jurusan {{ $item->nama }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus jurusan"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="5">Belum ada data jurusan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalJurusan" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Jurusan' : 'Tambah Jurusan' }}</h2>
            <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 0 16px">
                    <div class="admin-form-group">
                        <label for="jurusanNama">Nama Singkat</label>
                        <input type="text" id="jurusanNama" name="nama" value="{{ old('nama', $editing?->nama) }}" maxlength="30" placeholder="MPLB" required />
                    </div>
                    <div class="admin-form-group">
                        <label for="jurusanKode">Kode</label>
                        <input type="text" id="jurusanKode" name="kode" value="{{ old('kode', $editing?->kode) }}" maxlength="30" placeholder="MPLB-001" />
                    </div>
                </div>

                <div class="admin-form-group">
                    <label for="jurusanNamaLengkap">Nama Lengkap</label>
                    <input type="text" id="jurusanNamaLengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $editing?->nama_lengkap) }}" maxlength="150" placeholder="Manajemen Perkantoran dan Layanan Bisnis" required />
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 0 16px">
                    <div class="admin-form-group">
                        <label for="jurusanDurasi">Durasi</label>
                        <input type="text" id="jurusanDurasi" name="durasi" value="{{ old('durasi', $editing?->durasi ?? '3 Tahun') }}" maxlength="30" />
                    </div>
                    <div class="admin-form-group">
                        <label for="jurusanAkreditasi">Akreditasi</label>
                        <input type="text" id="jurusanAkreditasi" name="akreditasi" value="{{ old('akreditasi', $editing?->akreditasi ?? 'A') }}" maxlength="10" />
                    </div>
                    <div class="admin-form-group">
                        <label for="jurusanKuota">Kuota/Kelas</label>
                        <input type="text" id="jurusanKuota" name="kuota" value="{{ old('kuota', $editing?->kuota ?? '36 Siswa') }}" maxlength="30" />
                    </div>
                    <div class="admin-form-group">
                        <label for="jurusanUrutan">Urutan Tampil</label>
                        <input type="number" id="jurusanUrutan" name="urutan" value="{{ old('urutan', $editing?->urutan ?? 0) }}" min="0" max="999" />
                    </div>
                </div>

                <div class="admin-form-group">
                    <label for="jurusanDeskripsi">Deskripsi</label>
                    <textarea id="jurusanDeskripsi" name="deskripsi" rows="4" maxlength="5000" required>{{ old('deskripsi', $editing?->deskripsi) }}</textarea>
                </div>

                <div class="admin-form-group">
                    <label for="jurusanKompetensi">Kompetensi Keahlian</label>
                    <textarea id="jurusanKompetensi" name="kompetensi" rows="4" maxlength="5000" placeholder="Satu poin per baris">{{ old('kompetensi', $listValue($editing?->kompetensi)) }}</textarea>
                    <span class="form-hint">Tulis satu poin per baris.</span>
                </div>

                <div class="admin-form-group">
                    <label for="jurusanKarier">Prospek Karier</label>
                    <textarea id="jurusanKarier" name="karier" rows="3" maxlength="5000" placeholder="Satu poin per baris">{{ old('karier', $listValue($editing?->karier)) }}</textarea>
                    <span class="form-hint">Tulis satu poin per baris.</span>
                </div>

                <div class="admin-form-group">
                    <label for="jurusanFasilitas">Fasilitas</label>
                    <textarea id="jurusanFasilitas" name="fasilitas" rows="3" maxlength="5000" placeholder="Satu poin per baris">{{ old('fasilitas', $listValue($editing?->fasilitas)) }}</textarea>
                    <span class="form-hint">Tulis satu poin per baris.</span>
                </div>

                <div class="admin-form-group">
                    <label for="jurusanLogoFile">Logo Jurusan</label>
                    <input type="file" id="jurusanLogoFile" name="logo_file" accept="image/*" data-preview="jurusanLogoPreview" />
                    <span class="form-hint">Atau isi path manual:</span>
                    <input type="text" id="jurusanLogo" name="logo" value="{{ old('logo', $editing?->logo) }}" placeholder="images/logo-jurusan/mplb.png" maxlength="255" />
                    <div id="jurusanLogoPreview">
                        @if ($editing?->logo)
                            <img src="{{ $editing->logo_url }}" alt="Preview logo" class="preview-image" />
                        @endif
                    </div>
                </div>

                <div class="admin-form-group">
                    <label for="jurusanHeroFile">Foto Hero (halaman jurusan)</label>
                    <input type="file" id="jurusanHeroFile" name="hero_file" accept="image/*" data-preview="jurusanHeroPreview" />
                    <span class="form-hint">Atau isi path manual:</span>
                    <input type="text" id="jurusanHero" name="hero_image" value="{{ old('hero_image', $editing?->hero_image) }}" placeholder="images/mplb.jpg" maxlength="255" />
                    <div id="jurusanHeroPreview">
                        @if ($editing?->hero_image)
                            <img src="{{ $editing->hero_url }}" alt="Preview hero" class="preview-image" />
                        @endif
                    </div>
                </div>

                <button type="submit" class="admin-submit-btn">
                    <i class="fas fa-save"></i> Simpan Jurusan
                </button>
            </form>
        </div>
    </div>
@endsection
