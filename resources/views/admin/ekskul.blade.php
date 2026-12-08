@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('admin.ekskul.update', $editing) : route('admin.ekskul.store');
        $kategoriOptions = ['Akademik', 'Olahraga', 'Seni', 'Organisasi', 'Keagamaan', 'Sosial'];
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Ekstrakurikuler</h3>
            <a href="{{ route('admin.ekskul.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah Ekskul
            </a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 70px">Icon</th>
                        <th>Nama Ekskul</th>
                        <th>Kategori</th>
                        <th>Deskripsi</th>
                        <th style="width: 120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ekskul as $item)
                        <tr>
                            <td><img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="table-icon" loading="lazy" /></td>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td><span class="status-badge info">{{ $item->kategori }}</span></td>
                            <td class="cell-muted">{{ \Illuminate\Support\Str::limit($item->deskripsi, 120) }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.ekskul.index', ['edit' => $item->id]) }}" class="admin-btn-edit" title="Edit ekskul">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.ekskul.destroy', $item) }}" method="POST" data-confirm="Yakin hapus ekskul ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus ekskul"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="5">Belum ada ekskul</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalEkskul" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Ekskul' : 'Tambah Ekskul' }}</h2>
            <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="admin-form-group">
                    <label for="ekskulNama">Nama Ekskul</label>
                    <input type="text" id="ekskulNama" name="nama" value="{{ old('nama', $editing?->nama) }}" maxlength="150" required />
                </div>
                <div class="admin-form-group">
                    <label for="ekskulKategori">Kategori</label>
                    <select id="ekskulKategori" name="kategori" required>
                        @foreach ($kategoriOptions as $kategori)
                            <option value="{{ $kategori }}" @selected(old('kategori', $editing?->kategori ?? 'Akademik') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="ekskulDeskripsi">Deskripsi Singkat</label>
                    <textarea id="ekskulDeskripsi" name="deskripsi" rows="3" maxlength="2000" required>{{ old('deskripsi', $editing?->deskripsi) }}</textarea>
                </div>
                <div class="admin-form-group">
                    <label for="ekskulGambarFile">Upload Icon/Gambar</label>
                    <input type="file" id="ekskulGambarFile" name="gambar_file" accept="image/*" data-preview="ekskulGambarPreview" />
                    <span class="form-hint">Atau isi path manual:</span>
                    <input type="text" id="ekskulGambar" name="gambar" value="{{ old('gambar', $editing?->gambar) }}" placeholder="images/ekskul/english-club.png" maxlength="255" />
                    <div id="ekskulGambarPreview">
                        @if ($editing?->gambar)
                            <img src="{{ $editing->gambar_url }}" alt="Preview" class="preview-image" />
                        @endif
                    </div>
                </div>
                <button type="submit" class="admin-submit-btn">
                    <i class="fas fa-save"></i> Simpan Ekskul
                </button>
            </form>
        </div>
    </div>
@endsection
