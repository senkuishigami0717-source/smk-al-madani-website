@extends('layouts.dashboard')

@section('content')
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Reset Data Website</h3>
        </div>

        <div class="danger-zone">
            <h4><i class="fas fa-exclamation-triangle"></i> Tindakan permanen</h4>
            <p>
                Semua data berita, galeri, ekstrakurikuler, guru, siswa, pesan kontak, nilai, dan absensi
                akan dihapus permanen. Akun pengguna dan pengaturan statistik tidak ikut terhapus.
                Tindakan ini tidak dapat dibatalkan.
            </p>
        </div>

        <form action="{{ route('admin.reset.destroy') }}" method="POST" style="max-width: 600px" data-confirm="HAPUS SEMUA DATA? Berita, galeri, ekskul, guru, siswa, pesan, nilai, dan absensi akan dihapus permanen. Lanjutkan?">
            @csrf
            @method('DELETE')

            <div class="admin-form-group">
                <label for="resetPassword">Password Administrator</label>
                <input type="password" id="resetPassword" name="password" autocomplete="current-password" required />
            </div>
            <div class="admin-form-group">
                <label for="resetConfirmation">Ketik <strong>HAPUS</strong> untuk mengonfirmasi</label>
                <input type="text" id="resetConfirmation" name="confirmation" placeholder="HAPUS" autocomplete="off" required />
            </div>

            <button type="submit" class="danger-btn">
                <i class="fas fa-trash"></i> Reset Semua Data
            </button>
        </form>
    </div>
@endsection
