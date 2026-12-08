@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('admin.guru.update', $editing) : route('admin.guru.store');
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Guru &amp; Staff</h3>
            <a href="{{ route('admin.guru.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah Guru
            </a>
        </div>

        <div class="guru-admin-grid">
            @forelse ($guru as $item)
                <div class="guru-admin-card">
                    <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" loading="lazy" />
                    <div class="guru-admin-info">
                        <h4>{{ $item->nama }}</h4>
                        <p>{{ $item->jabatan }}</p>
                        <div class="guru-admin-actions">
                            <a href="{{ route('admin.guru.index', ['edit' => $item->id]) }}" title="Edit guru"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.guru.destroy', $item) }}" method="POST" data-confirm="Yakin hapus data guru ini?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="del" title="Hapus guru"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="empty-state">Belum ada guru</p>
            @endforelse
        </div>
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalGuru" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Guru' : 'Tambah Guru' }}</h2>
            <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="admin-form-group">
                    <label for="guruNama">Nama Lengkap + Gelar</label>
                    <input type="text" id="guruNama" name="nama" value="{{ old('nama', $editing?->nama) }}" maxlength="200" required />
                </div>
                <div class="admin-form-group">
                    <label for="guruJabatan">Jabatan / Mata Pelajaran</label>
                    <input type="text" id="guruJabatan" name="jabatan" value="{{ old('jabatan', $editing?->jabatan) }}" maxlength="150" required />
                </div>
                <div class="admin-form-group">
                    <label for="guruGambarFile">Upload Foto</label>
                    <input type="file" id="guruGambarFile" name="gambar_file" accept="image/*" data-preview="guruGambarPreview" />
                    <span class="form-hint">Atau isi path manual:</span>
                    <input type="text" id="guruGambar" name="gambar" value="{{ old('gambar', $editing?->gambar) }}" placeholder="images/guru-1.jpg" maxlength="255" />
                    <div id="guruGambarPreview">
                        @if ($editing?->gambar)
                            <img src="{{ $editing->gambar_url }}" alt="Preview" class="preview-image" />
                        @endif
                    </div>
                </div>
                <button type="submit" class="admin-submit-btn">
                    <i class="fas fa-save"></i> Simpan Guru
                </button>
            </form>
        </div>
    </div>
@endsection
