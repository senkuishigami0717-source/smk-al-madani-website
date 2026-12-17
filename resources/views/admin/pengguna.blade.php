@extends('layouts.dashboard')

@section('content')
    @php
        $formAction = $editing ? route('admin.pengguna.update', $editing) : route('admin.pengguna.store');
        $roleClasses = ['admin' => 'danger', 'guru' => 'info', 'kepsek' => 'warning', 'pengguna' => 'success'];
        $roleLabels = ['admin' => 'Admin', 'guru' => 'Guru', 'kepsek' => 'Kepala Sekolah', 'pengguna' => 'Pengguna'];
    @endphp

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Daftar Pengguna Sistem</h3>
            <a href="{{ route('admin.pengguna.index', ['create' => 1]) }}" class="admin-add-btn">
                <i class="fas fa-plus"></i> Tambah User
            </a>
        </div>
        <p class="form-hint" style="margin: -6px 0 16px">
            <i class="fas fa-circle-info"></i>
            Akun pengelola ekstrakurikuler dikelola terpisah di menu
            <a href="{{ route('admin.ekskul.index') }}">Akun Ekstrakurikuler</a>.
        </p>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Jabatan</th>
                        <th>Status</th>
                        <th style="width: 120px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                        <tr>
                            <td><strong>{{ $item->nama }}</strong></td>
                            <td>{{ $item->email }}</td>
                            <td><span class="status-badge {{ $roleClasses[$item->role] ?? 'info' }}">{{ $item->role }}</span></td>
                            <td>{{ $item->jabatan ?: '-' }}</td>
                            <td><span class="status-badge {{ $item->status === 'aktif' ? 'success' : 'danger' }}">{{ $item->status }}</span></td>
                            <td>
                                <div class="admin-actions">
                                    <a href="{{ route('admin.pengguna.index', ['edit' => $item->id]) }}" class="admin-btn-edit" title="Edit pengguna">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.pengguna.destroy', $item) }}" method="POST" data-confirm="Yakin hapus pengguna ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="admin-btn-del" title="Hapus pengguna"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr class="table-empty"><td colspan="6">Belum ada user</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('partials.dashboard-pagination', ['paginator' => $users])
    </div>
@endsection

@section('modals')
    <div class="admin-modal" id="modalUser" @if ($creating || $editing || $errors->any()) data-auto-open @endif>
        <div class="admin-modal-box">
            <button type="button" class="admin-modal-close" data-modal-close aria-label="Tutup">&times;</button>
            <h2>{{ $editing ? 'Edit User' : 'Tambah User' }}</h2>
            <form action="{{ $formAction }}" method="POST" autocomplete="off">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="admin-form-group">
                    <label for="userNamaInput">Nama Lengkap</label>
                    <input type="text" id="userNamaInput" name="nama" value="{{ old('nama', $editing?->nama) }}" maxlength="150" required />
                </div>
                <div class="admin-form-group">
                    <label for="userEmail">Email</label>
                    <input type="email" id="userEmail" name="email" value="{{ old('email', $editing?->email) }}" maxlength="100" required />
                </div>
                <div class="admin-form-group">
                    <label for="userPassword">Password</label>
                    <input
                        type="password"
                        id="userPassword"
                        name="password"
                        value=""
                        placeholder="{{ $editing ? 'Kosongkan jika tidak diubah' : 'cth: rahasia123' }}"
                        minlength="6"
                        autocomplete="new-password"
                        @if (! $editing) required @endif
                    />
                </div>
                <div class="admin-form-group">
                    <label for="userRole">Role</label>
                    <select id="userRole" name="role" required>
                        @foreach ($roleLabels as $value => $label)
                            <option value="{{ $value }}" @selected(old('role', $editing?->role ?? 'pengguna') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="admin-form-group">
                    <label for="userJabatanInput">Jabatan</label>
                    <input type="text" id="userJabatanInput" name="jabatan" value="{{ old('jabatan', $editing?->jabatan) }}" placeholder="cth: Guru Bahasa Arab" maxlength="150" />
                </div>
                <div class="admin-form-group">
                    <label for="userStatus">Status</label>
                    <select id="userStatus" name="status" required>
                        <option value="aktif" @selected(old('status', $editing?->status ?? 'aktif') === 'aktif')>Aktif</option>
                        <option value="nonaktif" @selected(old('status', $editing?->status) === 'nonaktif')>Nonaktif</option>
                    </select>
                </div>
                <button type="submit" class="admin-submit-btn">
                    <i class="fas fa-save"></i> Simpan User
                </button>
            </form>
        </div>
    </div>
@endsection
