@extends('layouts.dashboard')

@section('content')
    @php
        $kategoriOptions = $kategoriOptions ?? ['Akademik', 'Olahraga', 'Seni', 'Organisasi', 'Keagamaan', 'Sosial'];
        $akunEditing = $akunEkskul?->user;
        $akunAction = $akunEkskul
            ? ($akunEditing ? route('admin.ekskul.akun.update', $akunEkskul) : route('admin.ekskul.akun.store', $akunEkskul))
            : '#';
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Ekstrakurikuler &amp; Akun</h3>
            <a href="{{ route('admin.ekskul.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah Ekskul &amp; Akun
            </a>
        </div>
        <p class="form-hint" style="margin: -6px 0 16px">
            <i class="fas fa-circle-info"></i>
            Admin hanya membuat dan mengelola akun. Nama, kategori, deskripsi, dan foto ekskul diubah oleh pengelola masing-masing melalui panel ekskul.
        </p>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 70px">Icon</th>
                        <th>Nama Ekskul</th>
                        <th>Kategori</th>
                        <th>Profil</th>
                        <th>Akun Pengelola</th>
                        <th style="width: 150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($ekskul as $item)
                        @php($akun = $item->user)
                        <tr>
                            <td><img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" class="table-icon {{ $item->logo_gelap ? 'table-icon-dark' : '' }}" loading="lazy" /></td>
                            <td>
                                <strong>{{ $item->nama }}</strong>
                                <div class="form-hint" style="margin-top: 2px">
                                    <a href="{{ route('ekskul.show', $item->slug) }}" target="_blank" rel="noopener">Lihat halaman publik</a>
                                </div>
                            </td>
                            <td><span class="status-badge info">{{ $item->kategori }}</span></td>
                            <td>
                                @if ($item->profil_lengkap)
                                    <span class="status-badge success">Lengkap</span>
                                @else
                                    <span class="status-badge warning">Belum lengkap</span>
                                @endif
                            </td>
                            <td>
                                @if ($akun)
                                    <strong>{{ $akun->nama }}</strong>
                                    <div class="form-hint" style="margin-top: 2px">{{ $akun->email }}</div>
                                    <span class="status-badge {{ $akun->status === 'aktif' ? 'success' : 'danger' }}">{{ $akun->status }}</span>
                                @else
                                    <span class="status-badge warning">Belum ada akun</span>
                                @endif
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a
                                        href="{{ route('admin.ekskul.index', ['akun' => $item->id]) }}"
                                        class="admin-btn-edit"
                                        title="{{ $akun ? 'Kelola akun' : 'Buat akun' }}"
                                        style="width: auto; padding: 0 10px; gap: 6px"
                                    >
                                        <i class="fas {{ $akun ? 'fa-user-cog' : 'fa-user-plus' }}"></i>
                                        <span style="font-size: 11px; font-weight: 700">{{ $akun ? 'Akun' : 'Buat Akun' }}</span>
                                    </a>
                                    <form action="{{ route('admin.ekskul.destroy', $item) }}" method="POST" data-confirm="Yakin hapus ekskul {{ $item->nama }} beserta akunnya?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus ekskul"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="6">Belum ada ekskul</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalEkskulBaru" @if ($creating) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>Tambah Ekskul &amp; Akun</h2>
            <p class="form-hint" style="margin: -6px 0 16px">
                Ekskul baru dibuat bersama akun pengelolanya. Pengelola melengkapi deskripsi dan foto dari panel ekskul.
            </p>
            <form action="{{ route('admin.ekskul.store') }}" method="POST" autocomplete="off">
                @csrf
                <input type="hidden" name="form_type" value="create" />

                <div class="admin-form-group">
                    <label for="ekskulNama">Nama Ekskul</label>
                    <input type="text" id="ekskulNama" name="ekskul_nama" value="{{ old('form_type') === 'create' ? old('ekskul_nama') : '' }}" maxlength="150" required />
                </div>
                <div class="admin-form-group">
                    <label for="ekskulKategori">Kategori</label>
                    <select id="ekskulKategori" name="kategori" required>
                        @foreach ($kategoriOptions as $kategori)
                            <option value="{{ $kategori }}" @selected((old('form_type') === 'create' ? old('kategori') : null) === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="createAkunNama">Nama Penanggung Jawab / Pembina</label>
                    <input type="text" id="createAkunNama" name="akun_nama" value="{{ old('form_type') === 'create' ? old('akun_nama') : '' }}" maxlength="150" required />
                </div>
                <div class="admin-form-group">
                    <label for="createEmail">Email Login</label>
                    <input type="email" id="createEmail" name="email" value="{{ old('form_type') === 'create' ? old('email') : '' }}" maxlength="100" required />
                </div>
                <div class="admin-form-group">
                    <label for="createPassword">Password</label>
                    <input type="password" id="createPassword" name="password" placeholder="Minimal 6 karakter" minlength="6" autocomplete="new-password" required />
                </div>
                <button type="submit" class="admin-submit-btn">
                    <i class="fas fa-save"></i> Simpan Ekskul &amp; Akun
                </button>
            </form>
        </div>
    </div>

    @if ($akunEkskul)
        <div class="admin-modal" id="modalAkunEkskul" data-auto-open>
            <div class="admin-modal-box">
                <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
                <h2>{{ $akunEditing ? 'Kelola Akun ' . $akunEkskul->nama : 'Buat Akun ' . $akunEkskul->nama }}</h2>
                <form action="{{ $akunAction }}" method="POST" autocomplete="off">
                    @csrf
                    @if ($akunEditing)
                        @method('PUT')
                    @endif
                    <input type="hidden" name="form_type" value="akun" />
                    <input type="hidden" name="ekskul_id" value="{{ $akunEkskul->id }}" />

                    <div class="admin-form-group">
                        <label for="akunNama">Nama Penanggung Jawab / Pembina</label>
                        <input type="text" id="akunNama" name="akun_nama" value="{{ old('form_type') === 'akun' ? old('akun_nama', $akunEditing?->nama) : ($akunEditing?->nama ?? '') }}" maxlength="150" required />
                    </div>
                    <div class="admin-form-group">
                        <label for="akunEmail">Email Login</label>
                        <input type="email" id="akunEmail" name="email" value="{{ old('form_type') === 'akun' ? old('email', $akunEditing?->email) : ($akunEditing?->email ?? '') }}" maxlength="100" required />
                    </div>
                    <div class="admin-form-group">
                        <label for="akunPassword">Password {{ $akunEditing ? 'Baru' : '' }}</label>
                        <input type="password" id="akunPassword" name="password" placeholder="{{ $akunEditing ? 'Kosongkan jika tidak diubah' : 'Minimal 6 karakter' }}" minlength="6" autocomplete="new-password" @if (! $akunEditing) required @endif />
                    </div>
                    @if ($akunEditing)
                        <div class="admin-form-group">
                            <label for="akunStatus">Status Akun</label>
                            <select id="akunStatus" name="status" required>
                                <option value="aktif" @selected(old('status', $akunEditing->status) === 'aktif')>Aktif</option>
                                <option value="nonaktif" @selected(old('status', $akunEditing->status) === 'nonaktif')>Nonaktif</option>
                            </select>
                        </div>
                    @endif
                    <button type="submit" class="admin-submit-btn">
                        <i class="fas fa-save"></i> {{ $akunEditing ? 'Simpan Perubahan Akun' : 'Buat Akun' }}
                    </button>
                </form>

                @if ($akunEditing)
                    <form action="{{ route('admin.ekskul.akun.destroy', $akunEkskul) }}" method="POST" style="margin-top: 16px" data-confirm="Yakin hapus akun pengelola {{ $akunEkskul->nama }}? Data ekskul tetap tersimpan.">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="danger-btn" style="width: 100%; justify-content: center">
                            <i class="fas fa-user-minus"></i> Hapus Akun Pengelola
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
@endsection
