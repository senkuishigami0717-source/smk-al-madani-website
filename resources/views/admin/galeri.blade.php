@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('admin.galeri.update', $editing) : route('admin.galeri.store');
        $kategoriOptions = ['akademik' => 'Akademik', 'olahraga' => 'Olahraga', 'seni' => 'Seni', 'kegiatan' => 'Kegiatan', 'upacara' => 'Upacara'];
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Galeri</h3>
            <a href="{{ route('admin.galeri.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah Foto
            </a>
        </div>

        <div class="galeri-admin-grid">
            @forelse ($galeri as $item)
                <div class="galeri-admin-card">
                    <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy" />
                    <div class="galeri-admin-info">
                        <h4>{{ $item->judul }}</h4>
                        <span>{{ $item->kategori }}</span>
                        <div class="galeri-admin-actions">
                            <a href="{{ route('admin.galeri.index', ['edit' => $item->id]) }}" title="Edit foto"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.galeri.destroy', $item) }}" method="POST" data-confirm="Yakin hapus foto ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="del" title="Hapus foto"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="empty-state">Belum ada foto</p>
            @endforelse
        </div>
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalGaleri" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Foto' : 'Tambah Foto' }}</h2>
            <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="admin-form-group">
                    <label for="galeriJudul">Judul Foto</label>
                    <input type="text" id="galeriJudul" name="judul" value="{{ old('judul', $editing?->judul) }}" maxlength="200" required />
                </div>
                <div class="admin-form-group">
                    <label for="galeriKategori">Kategori</label>
                    <select id="galeriKategori" name="kategori" required>
                        @foreach ($kategoriOptions as $value => $label)
                            <option value="{{ $value }}" @selected(old('kategori', $editing?->kategori ?? 'akademik') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="galeriGambarFile">Upload Foto</label>
                    <input type="file" id="galeriGambarFile" name="gambar_file" accept="image/*" data-preview="galeriGambarPreview" />
                    <span class="form-hint">Atau isi path manual:</span>
                    <input type="text" id="galeriGambar" name="gambar" value="{{ old('gambar', $editing?->gambar) }}" placeholder="images/galeri-1.jpg" maxlength="255" />
                    <div id="galeriGambarPreview">
                        @if ($editing?->gambar)
                            <img src="{{ $editing->gambar_url }}" alt="Preview" class="preview-image" />
                        @endif
                    </div>
                </div>
                <button type="submit" class="admin-submit-btn">
                    <i class="fas fa-save"></i> Simpan Foto
                </button>
            </form>
        </div>
    </div>
@endsection
