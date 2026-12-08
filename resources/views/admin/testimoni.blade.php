@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('admin.testimoni.update', $editing) : route('admin.testimoni.store');
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Testimoni Alumni</h3>
            <a href="{{ route('admin.testimoni.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah Testimoni
            </a>
        </div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 70px">Foto</th>
                        <th>Nama Alumni</th>
                        <th>Jurusan / Angkatan</th>
                        <th>Testimoni</th>
                        <th style="width: 100px">Status</th>
                        <th style="width: 120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($testimoni as $item)
                        <tr>
                            <td>
                                @if ($item->foto_url)
                                    <img src="{{ $item->foto_url }}" alt="{{ $item->nama }}" class="table-icon" style="border-radius: 50%; object-fit: cover" loading="lazy" />
                                @else
                                    <span class="table-avatar" style="background: {{ $item->warna }}">{{ $item->inisial }}</span>
                                @endif
                            </td>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td>
                                <div>
                                    <span>{{ $item->jurusan ?: '-' }}</span>
                                    <div class="cell-muted">{{ $item->angkatan ? 'Angkatan '.$item->angkatan : '-' }}</div>
                                </div>
                            </td>
                            <td class="cell-muted">{{ \Illuminate\Support\Str::limit($item->isi, 100) }}</td>
                            <td>
                                @if ($item->aktif)
                                    <span class="status-badge success">Tampil</span>
                                @else
                                    <span class="status-badge danger">Disembunyikan</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.testimoni.index', ['edit' => $item->id]) }}" class="admin-btn-edit" title="Edit testimoni">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.testimoni.destroy', $item) }}" method="POST" data-confirm="Yakin hapus testimoni {{ $item->nama }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus testimoni"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="6">Belum ada testimoni</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalTestimoni" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit Testimoni' : 'Tambah Testimoni' }}</h2>
            <form action="{{ $formAction }}" method="POST" enctype="multipart/form-data">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 0 16px">
                    <div class="admin-form-group">
                        <label for="testimoniNama">Nama Alumni</label>
                        <input type="text" id="testimoniNama" name="nama" value="{{ old('nama', $editing?->nama) }}" maxlength="100" placeholder="Rizky Ahmad" required />
                    </div>
                    <div class="admin-form-group">
                        <label for="testimoniJurusan">Jurusan</label>
                        <input type="text" id="testimoniJurusan" name="jurusan" value="{{ old('jurusan', $editing?->jurusan) }}" maxlength="30" placeholder="PPLG" />
                    </div>
                    <div class="admin-form-group">
                        <label for="testimoniAngkatan">Angkatan</label>
                        <input type="text" id="testimoniAngkatan" name="angkatan" value="{{ old('angkatan', $editing?->angkatan) }}" maxlength="20" placeholder="2020" />
                    </div>
                    <div class="admin-form-group">
                        <label for="testimoniUrutan">Urutan Tampil</label>
                        <input type="number" id="testimoniUrutan" name="urutan" value="{{ old('urutan', $editing?->urutan ?? 0) }}" min="0" max="999" />
                    </div>
                </div>

                <div class="admin-form-group">
                    <label for="testimoniIsi">Isi Testimoni</label>
                    <textarea id="testimoniIsi" name="isi" rows="4" maxlength="1000" placeholder="Tulis kesan dan pesan alumni..." required>{{ old('isi', $editing?->isi) }}</textarea>
                </div>

                <div class="admin-form-group">
                    <label for="testimoniFotoFile">Foto Alumni</label>
                    <input type="file" id="testimoniFotoFile" name="foto_file" accept="image/*" data-preview="testimoniFotoPreview" />
                    <span class="form-hint">Kosongkan jika ingin memakai inisial nama. Atau isi path manual:</span>
                    <input type="text" id="testimoniFoto" name="foto" value="{{ old('foto', $editing?->foto) }}" placeholder="uploads/testimoni/foto.jpg" maxlength="255" />
                    <div id="testimoniFotoPreview">
                        @if ($editing?->foto)
                            <img src="{{ $editing->foto_url }}" alt="Preview foto" class="preview-image" style="width: 96px; height: 96px; border-radius: 50%; object-fit: cover" />
                        @endif
                    </div>
                </div>

                <div class="admin-form-group">
                    <input type="hidden" name="aktif" value="0" />
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer">
                        <input type="checkbox" name="aktif" value="1" style="width: auto" @checked(old('aktif', $editing?->aktif ?? true)) />
                        Tampilkan testimoni ini di beranda
                    </label>
                </div>

                <button type="submit" class="admin-submit-btn">
                    <i class="fas fa-save"></i> Simpan Testimoni
                </button>
            </form>
        </div>
    </div>
@endsection
