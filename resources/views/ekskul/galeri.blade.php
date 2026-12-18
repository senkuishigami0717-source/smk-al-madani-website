@extends('layouts.dashboard')

@section('content')
    <div class="admin-card" style="margin-bottom: 24px">
        <div class="admin-card-header">
            <h3>Unggah Foto Kegiatan</h3>
            <span class="status-badge info">{{ $fotos->count() }} / {{ $maxFoto }} foto</span>
        </div>
        <form action="{{ route('ekskul.galeri.store') }}" method="POST" enctype="multipart/form-data" style="max-width: 680px">
            @csrf
            <div class="admin-form-group">
                <label for="galeriFoto">Pilih Foto (bisa lebih dari satu)</label>
                <input type="file" id="galeriFoto" name="foto[]" accept="image/jpeg,image/png,image/webp" multiple required />
                <span class="form-hint">Format JPG, PNG, atau WEBP. Maksimal 5 MB per foto dan otomatis dikompres. Maksimal 10 foto sekali unggah, total {{ $maxFoto }} foto per ekskul. Foto pertama otomatis menjadi latar banner halaman ekskul.</span>
            </div>
            <div class="admin-form-group">
                <label for="galeriKeterangan">Keterangan (opsional)</label>
                <input type="text" id="galeriKeterangan" name="keterangan" value="{{ old('keterangan') }}" maxlength="200" placeholder="Contoh: Latihan rutin Jumat sore" />
                <span class="form-hint">Berlaku untuk foto yang diunggah sekarang dan masih bisa diubah per foto setelah diunggah.</span>
            </div>
            <button type="submit" class="admin-submit-btn" style="background: #0f766e">
                <i class="fas fa-cloud-arrow-up"></i> Unggah ke Galeri
            </button>
        </form>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>Galeri Foto {{ $ekskul->nama }}</h3>
            <a href="{{ route('ekskul.show', $ekskul->slug) }}" target="_blank" rel="noopener" class="status-badge info" style="text-decoration: none">
                Lihat Halaman Publik <i class="fas fa-arrow-up-right-from-square" style="font-size: 10px"></i>
            </a>
        </div>

        @if ($fotos->isEmpty())
            <div class="empty-state">
                <i class="fas fa-images"></i>
                Belum ada foto kegiatan. Unggah foto pertama melalui formulir di atas.
            </div>
        @else
            <div class="ekskul-galeri-grid">
                @foreach ($fotos as $foto)
                    <div class="ekskul-galeri-item">
                        <a href="{{ $foto->gambar_url }}" target="_blank" rel="noopener" class="ekskul-galeri-thumb" title="Lihat ukuran penuh">
                            <img src="{{ $foto->gambar_url }}" alt="{{ $foto->keterangan ?: 'Foto kegiatan '.$ekskul->nama }}" loading="lazy" />
                        </a>
                        <div class="ekskul-galeri-body">
                            <form action="{{ route('ekskul.galeri.update', $foto) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="admin-form-group" style="margin-bottom: 8px">
                                    <input
                                        type="text"
                                        name="keterangan"
                                        value="{{ old('keterangan', $foto->keterangan) }}"
                                        maxlength="200"
                                        placeholder="Tambah keterangan..."
                                        aria-label="Keterangan foto"
                                    />
                                </div>
                                <button type="submit" class="admin-btn-edit" style="width: 100%; height: 34px; gap: 6px; display: inline-flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-floppy-disk"></i> Simpan Keterangan
                                </button>
                            </form>
                            <div class="ekskul-galeri-meta">
                                <i class="fas fa-clock"></i> {{ $foto->created_at?->format('d/m/Y') ?? '-' }}
                            </div>
                            <form action="{{ route('ekskul.galeri.destroy', $foto) }}" method="POST" data-confirm="Yakin hapus foto ini dari galeri?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="danger-btn" style="width: 100%; justify-content: center;">
                                    <i class="fas fa-trash"></i> Hapus Foto
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
