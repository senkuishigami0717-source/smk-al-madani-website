@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('admin.berita.update', $editing) : route('admin.berita.store');
        $tanggalValue = old('tanggal') ?: $editing?->tanggal?->translatedFormat('d F Y');
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Berita</h3>
            <a href="{{ route('admin.berita.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah Berita
            </a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 80px">Gambar</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($berita as $item)
                        <tr>
                            <td><img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="table-thumb" loading="lazy" /></td>
                            <td class="cell-title"><strong>{{ $item->judul }}</strong></td>
                            <td><span class="status-badge info">{{ $item->kategori_label }}</span></td>
                            <td>{{ $item->tanggal_label }}</td>
                            <td>
                                <span class="status-badge {{ $item->status === 'published' ? 'success' : 'warning' }}">
                                    {{ strtoupper($item->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.berita.index', ['edit' => $item->id]) }}" class="admin-btn-edit" title="Edit berita">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.berita.destroy', $item) }}" method="POST" data-confirm="Yakin hapus berita ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus berita"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="6">Belum ada berita</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $berita])
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalBerita" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Berita' : 'Tambah Berita' }}</h2>
            <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="admin-form-group">
                    <label for="beritaJudul">Judul Berita</label>
                    <input type="text" id="beritaJudul" name="judul" value="{{ old('judul', $editing?->judul) }}" maxlength="255" required />
                </div>
                <div class="admin-form-group">
                    <label for="beritaKategori">Kategori</label>
                    <select id="beritaKategori" name="kategori" required>
                        @foreach (['PENGUMUMAN' => 'Pengumuman', 'PRESTASI' => 'Prestasi', 'KEGIATAN' => 'Kegiatan', 'AKADEMIK' => 'Akademik'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('kategori', $editing?->kategori ?? 'PENGUMUMAN') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="beritaTanggal">Tanggal</label>
                    <input type="text" id="beritaTanggal" name="tanggal" value="{{ $tanggalValue }}" placeholder="cth: 15 Januari 2026" required />
                </div>
                <div class="admin-form-group">
                    <label for="beritaRingkasan">Ringkasan</label>
                    <textarea id="beritaRingkasan" name="ringkasan" rows="3" maxlength="500" required>{{ old('ringkasan', $editing?->ringkasan) }}</textarea>
                </div>
                <div class="admin-form-group">
                    <label for="beritaGambarFile">Foto Berita</label>
                    <input type="file" id="beritaGambarFile" name="gambar_file" accept="image/*" data-preview="beritaGambarPreview" />
                    <span class="form-hint">Atau isi path manual:</span>
                    <input type="text" id="beritaGambar" name="gambar" value="{{ old('gambar', $editing?->gambar) }}" placeholder="images/galeri-1.jpg" maxlength="255" />
                    <div id="beritaGambarPreview">
                        @if ($editing?->gambar)
                            <img src="{{ $editing->gambar_url }}" alt="Preview" class="preview-image" />
                        @endif
                    </div>
                </div>
                <div class="admin-form-group">
                    <label for="beritaKonten">Konten (HTML boleh)</label>
                    <textarea id="beritaKonten" name="konten" rows="6" required>{{ old('konten', $editing?->konten) }}</textarea>
                </div>
                <div class="admin-form-group">
                    <label for="beritaStatus">Status</label>
                    <select id="beritaStatus" name="status" required>
                        <option value="published" @selected(old('status', $editing?->status ?? 'published') === 'published')>Published</option>
                        <option value="draft" @selected(old('status', $editing?->status) === 'draft')>Draft (menunggu approval)</option>
                    </select>
                </div>
                <button type="submit" class="admin-submit-btn">
                    <i class="fas fa-save"></i> Simpan Berita
                </button>
            </form>
        </div>
    </div>
@endsection
