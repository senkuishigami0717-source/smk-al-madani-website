@extends('layouts.site')

@section('title', $ekskul->nama . ' - SMK Al-Madani Garut')
@section('description', \Illuminate\Support\Str::limit($ekskul->deskripsi ?: 'Informasi lengkap ekstrakurikuler ' . $ekskul->nama, 155))
@section('og_image', $ekskul->gambar_url)

@section('content')
    @php
        $fotos = $ekskul->fotos;
        $heroCover = $fotos->first()?->gambar_url;
        $heroBackground = $heroCover
            ? "linear-gradient(135deg, rgba(15, 23, 42, 0.72), rgba(17, 24, 39, 0.9)), url('".e($heroCover)."')"
            : 'linear-gradient(135deg, '.e($ekskul->warna_hero).', #111827)';
        $statusTampil = $ekskul->status_tampil;
        $bolehDaftar = $statusTampil !== 'Tutup Pendaftaran';
        $pakaiLinkEksternal = $bolehDaftar && filled($ekskul->kontak_pendaftaran);
        $daftarUrl = $pakaiLinkEksternal ? $ekskul->kontak_pendaftaran : route('kontak');
    @endphp

    <!-- HERO EKSKUL -->
    <section
        class="jurusan-hero ekskul-hero"
        id="ekskulHero"
        style="background-image: {!! $heroBackground !!}"
    >
        <div class="jurusan-hero-overlay"></div>
        <div class="jurusan-hero-content">
            <div class="jurusan-hero-logo {{ $ekskul->logo_gelap ? 'jurusan-hero-logo-dark' : '' }}" id="ekskulHeroLogo">
                <img src="{{ $ekskul->gambar_url }}" alt="Logo {{ $ekskul->nama }}" />
            </div>
            <span class="jurusan-hero-badge">EKSTRAKURIKULER</span>
            <h1>{{ $ekskul->nama }}</h1>
            <p>{{ $ekskul->kategori }}</p>

            @if ($fotos->isNotEmpty())
                <div class="ekskul-hero-galeri" aria-label="Foto kegiatan {{ $ekskul->nama }}">
                    @foreach ($fotos->take(4) as $foto)
                        <button
                            type="button"
                            class="ekskul-hero-thumb"
                            data-lightbox="{{ $foto->gambar_url }}"
                            data-caption="{{ $foto->keterangan ?: 'Kegiatan '.$ekskul->nama }}"
                            aria-label="Lihat foto kegiatan {{ $ekskul->nama }}"
                        >
                            <img src="{{ $foto->gambar_url }}" alt="{{ $foto->keterangan ?: 'Kegiatan '.$ekskul->nama }}" loading="lazy" />
                        </button>
                    @endforeach
                    @if ($fotos->count() > 4)
                        <a href="#galeri-ekskul" class="ekskul-hero-thumb ekskul-hero-thumb-more" aria-label="Lihat semua foto kegiatan">
                            +{{ $fotos->count() - 4 }}
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </section>

    <!-- KONTEN DETAIL -->
    <section class="section">
        <div class="section-container">
            <div class="jurusan-detail-grid">
                <!-- Kolom Kiri -->
                <div class="jurusan-detail-main reveal">
                    <div class="jurusan-block">
                        <h2>
                            <i class="fas fa-book-open text-green-600"></i> Tentang Ekskul
                        </h2>
                        <p>{{ $ekskul->deskripsi ?: 'Profil ekskul ini sedang dilengkapi oleh pengelola.' }}</p>
                    </div>

                    <div class="jurusan-block">
                        <h2>
                            <i class="fas fa-calendar-check text-blue-600"></i> Kegiatan Rutin
                        </h2>
                        <ul class="jurusan-list">
                            @foreach ($ekskul->kegiatan_rutin_list as $kegiatan)
                                <li>{{ $kegiatan }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="jurusan-block">
                        <h2>
                            <i class="fas fa-trophy text-yellow-500"></i> Prestasi &amp; Pencapaian
                        </h2>
                        <ul class="jurusan-list">
                            @foreach ($ekskul->prestasi_list as $prestasi)
                                <li>{{ $prestasi }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="jurusan-block">
                        <h2>
                            <i class="fas fa-lightbulb text-orange-500"></i> Manfaat Ikut Ekskul
                        </h2>
                        <div class="jurusan-karier">
                            @foreach ($ekskul->manfaat_list as $manfaat)
                                <span class="karier-badge">{{ $manfaat }}</span>
                            @endforeach
                        </div>
                    </div>

                    @if ($fotos->isNotEmpty())
                        <div class="jurusan-block" id="galeri-ekskul">
                            <h2>
                                <i class="fas fa-images text-teal-600"></i> Galeri Kegiatan
                            </h2>
                            <div class="ekskul-galeri-publik">
                                @foreach ($fotos as $foto)
                                    <div
                                        class="ekskul-galeri-foto"
                                        data-lightbox="{{ $foto->gambar_url }}"
                                        data-caption="{{ $foto->keterangan ?: $ekskul->nama }}"
                                        role="button"
                                        tabindex="0"
                                    >
                                        <img src="{{ $foto->gambar_url }}" alt="{{ $foto->keterangan ?: 'Kegiatan '.$ekskul->nama }}" loading="lazy" />
                                        @if (filled($foto->keterangan))
                                            <span class="ekskul-galeri-keterangan">{{ $foto->keterangan }}</span>
                                        @endif
                                        <span class="galeri-zoom"><i class="fas fa-search-plus"></i></span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Kolom Kanan -->
                <div class="jurusan-detail-side">
                    <div class="jurusan-info-card reveal">
                        <h3>Info Ekskul</h3>
                        <div class="jurusan-info-item">
                            <span class="info-label">Kategori</span>
                            <span class="info-value">{{ $ekskul->kategori }}</span>
                        </div>
                        <div class="jurusan-info-item">
                            <span class="info-label">Jadwal</span>
                            <span class="info-value">{{ $ekskul->jadwal_tampil }}</span>
                        </div>
                        <div class="jurusan-info-item">
                            <span class="info-label">Pembina</span>
                            <span class="info-value">{{ $ekskul->pembina_tampil }}</span>
                        </div>
                        <div class="jurusan-info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value font-bold {{ $ekskul->status_class }}">{{ $statusTampil }}</span>
                        </div>
                    </div>

                    <div class="jurusan-cta-card reveal">
                        <h3>Tertarik Bergabung?</h3>
                        @if ($bolehDaftar)
                            <p>
                                Daftarkan dirimu sekarang di ekskul
                                <strong>{{ $ekskul->nama }}</strong>
                            </p>
                        @else
                            <p>
                                Pendaftaran ekskul <strong>{{ $ekskul->nama }}</strong> sedang ditutup.
                                Hubungi sekolah untuk informasi pendaftaran berikutnya.
                            </p>
                        @endif
                        <a href="{{ $daftarUrl }}" @if ($pakaiLinkEksternal) target="_blank" rel="noopener" @endif class="jurusan-cta-btn">
                            {{ $bolehDaftar ? 'Daftar Sekarang' : 'Hubungi Kami' }} <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="jurusan-other reveal">
                        <h3>Ekskul Lainnya</h3>
                        <div class="other-jurusan-list">
                            @forelse ($lainnya as $item)
                                <a href="{{ route('ekskul.show', $item->slug) }}" class="other-jurusan-item">
                                    <div class="other-jurusan-logo" style="background: #fff">
                                        <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" loading="lazy" />
                                    </div>
                                    <div>
                                        <h4>{{ $item->nama }}</h4>
                                        <p>{{ $item->kategori }}</p>
                                    </div>
                                    <span><i class="fas fa-arrow-right"></i></span>
                                </a>
                            @empty
                                <p style="font-size: 12px; color: #6b7280">Belum ada ekskul lain.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section reveal">
        <div class="cta-content">
            <h2>Kembangkan Bakatmu!</h2>
            <p>Bergabung dengan ekskul favoritmu di SMK Al-Madani Garut.</p>
            <a href="{{ route('ekskul.index') }}" class="cta-button">
                Lihat Semua Ekskul <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

    @if ($fotos->isNotEmpty())
        <!-- LIGHTBOX GALERI -->
        <div class="lightbox" id="lightbox">
            <button class="lightbox-close" type="button" aria-label="Tutup">×</button>
            <div class="lightbox-content">
                <img src="" alt="" id="lightboxImg" />
                <div class="lightbox-caption" id="lightboxCaption">Foto Kegiatan</div>
            </div>
        </div>
    @endif
@endsection
