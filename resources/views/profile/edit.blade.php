@extends('layouts.dashboard')

@section('content')
    @php
        $accent = match ($user->role) {
            'guru' => '#15803d',
            'kepsek' => '#581c87',
            'ekskul' => '#0f766e',
            default => '#1e3a8a',
        };
        $roleLabel = match ($user->role) {
            'admin' => 'Administrator',
            'guru' => 'Guru',
            'kepsek' => 'Kepala Sekolah',
            'ekskul' => 'Pengelola Ekskul',
            default => 'Pengguna',
        };
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Informasi Profil</h3>
            <span class="status-badge info">{{ $roleLabel }}</span>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" style="max-width: 640px">
            @csrf
            @method('PUT')

            <div class="profile-photo-row">
                <div class="profile-photo" style="border-color: {{ $accent }}">
                    @if ($user->foto)
                        <img src="{{ asset($user->foto) }}" alt="Foto profil {{ $user->nama }}" />
                    @else
                        {{ $user->avatar }}
                    @endif
                </div>
                <div class="profile-photo-field">
                    <div class="admin-form-group" style="margin-bottom: 0">
                        <label for="profileFoto">Ganti Foto Profil</label>
                        <input type="file" id="profileFoto" name="foto_file" accept="image/jpeg,image/png,image/webp" data-preview="profileFotoPreview" />
                        <span class="form-hint">Format JPG, PNG, atau WEBP. Maksimal 2 MB dan otomatis dikompres.</span>
                    </div>
                    <div id="profileFotoPreview"></div>
                </div>
            </div>

            <hr class="profile-divider" />

            <div class="admin-form-group">
                <label for="profileNama">Nama Lengkap</label>
                <input type="text" id="profileNama" name="nama" value="{{ old('nama', $user->nama) }}" maxlength="150" required />
            </div>
            <div class="admin-form-group">
                <label for="profileEmail">Email</label>
                <input type="email" id="profileEmail" name="email" value="{{ old('email', $user->email) }}" maxlength="100" required />
            </div>
            <div class="admin-form-group">
                <label for="profileJabatan">Jabatan</label>
                <input type="text" id="profileJabatan" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}" placeholder="cth: Guru Bahasa Arab" maxlength="150" />
            </div>

            <h4 class="profile-section-title">Ganti Password</h4>
            <p class="form-hint" style="margin-top: -8px; margin-bottom: 16px">
                Biarkan kosong jika tidak ingin mengganti password.
            </p>

            <div class="admin-form-group">
                <label for="profileCurrentPassword">Password Saat Ini</label>
                <input type="password" id="profileCurrentPassword" name="current_password" autocomplete="current-password" placeholder="Password yang dipakai sekarang" />
            </div>
            <div class="admin-form-group">
                <label for="profilePassword">Password Baru</label>
                <input type="password" id="profilePassword" name="password" minlength="6" autocomplete="new-password" placeholder="Minimal 6 karakter" />
            </div>
            <div class="admin-form-group">
                <label for="profilePasswordConfirmation">Konfirmasi Password Baru</label>
                <input type="password" id="profilePasswordConfirmation" name="password_confirmation" minlength="6" autocomplete="new-password" placeholder="Ulangi password baru" />
            </div>

            <button type="submit" class="admin-submit-btn" style="background: {{ $accent }}">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
        </form>

        @if ($user->foto)
            <div class="profile-photo-delete">
                <form action="{{ route('profile.photo.destroy') }}" method="POST" data-confirm="Yakin hapus foto profil?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="danger-btn">
                        <i class="fas fa-trash"></i> Hapus Foto Profil
                    </button>
                </form>
            </div>
        @endif
    </div>
@endsection
