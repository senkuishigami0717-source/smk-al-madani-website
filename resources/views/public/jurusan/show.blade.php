@extends('layouts.site')

@section('title', $jurusan->nama . ' - SMK Al-Madani Garut')
@section('description', \Illuminate\Support\Str::limit($jurusan->deskripsi ?: 'Informasi lengkap program keahlian ' . $jurusan->nama, 155))
@section('og_image', $jurusan->hero_url)

@section('content')
    <!-- HERO JURUSAN -->
    <section
        class="jurusan-hero"
        id="jurusanHero"
        style="background-image: url('{{ $jurusan->hero_url }}')"
    >
        <div class="jurusan-hero-overlay"></div>
        <div class="jurusan-hero-content">
            <div class="jurusan-hero-logo" id="jurusanHeroLogo">
                <img src="{{ $jurusan->logo_url }}" alt="Logo {{ $jurusan->nama }}" />
            </div>
            <span class="jurusan-hero-badge">PROGRAM KEAHLIAN</span>
            <h1>{{ $jurusan->nama }}</h1>
            <p>{{ $jurusan->nama_lengkap }}</p>
        </div>
    </section>

    <!-- KONTEN JURUSAN -->
    <section class="section">
        <div class="section-container">
            <div class="jurusan-detail-grid">
                <!-- Kolom Kiri: Deskripsi -->
                <div class="jurusan-detail-main reveal">
                    <div class="jurusan-block">
                        <h2>
                            <i class="fas fa-book-open" style="color: #3b82f6; margin-right: 8px"></i>
                            Tentang Jurusan
                        </h2>
                        <p>{{ $jurusan->deskripsi }}</p>
                    </div>

                    <div class="jurusan-block">
                        <h2>
                            <i class="fas fa-bullseye" style="color: #f97316; margin-right: 8px"></i>
                            Kompetensi Keahlian
                        </h2>
                        @if (! empty($jurusan->kompetensi))
                            <ul class="jurusan-list">
                                @foreach ($jurusan->kompetensi as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p style="color: var(--text-muted)">Belum ada data kompetensi.</p>
                        @endif
                    </div>

                    <div class="jurusan-block">
                        <h2>
                            <i class="fas fa-rocket" style="color: #a855f7; margin-right: 8px"></i>
                            Prospek Karier
                        </h2>
                        @if (! empty($jurusan->karier))
                            <div class="jurusan-karier">
                                @foreach ($jurusan->karier as $item)
                                    <span class="karier-badge">{{ $item }}</span>
                                @endforeach
                            </div>
                        @else
                            <p style="color: var(--text-muted)">Belum ada data prospek karier.</p>
                        @endif
                    </div>

                    <div class="jurusan-block">
                        <h2>
                            <i class="fas fa-building" style="color: #22c55e; margin-right: 8px"></i>
                            Fasilitas
                        </h2>
                        @if (! empty($jurusan->fasilitas))
                            <ul class="jurusan-list">
                                @foreach ($jurusan->fasilitas as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p style="color: var(--text-muted)">Belum ada data fasilitas.</p>
                        @endif
                    </div>
                </div>

                <!-- Kolom Kanan: Info Singkat -->
                <div class="jurusan-detail-side">
                    <div class="jurusan-info-card reveal">
                        <h3>Info Singkat</h3>
                        <div class="jurusan-info-item">
                            <span class="info-label">Kode</span>
                            <span class="info-value">{{ $jurusan->kode ?: '-' }}</span>
                        </div>
                        <div class="jurusan-info-item">
                            <span class="info-label">Durasi</span>
                            <span class="info-value">{{ $jurusan->durasi ?: '3 Tahun' }}</span>
                        </div>
                        <div class="jurusan-info-item">
                            <span class="info-label">Akreditasi</span>
                            <span class="info-value">{{ $jurusan->akreditasi ?: 'A' }}</span>
                        </div>
                        <div class="jurusan-info-item">
                            <span class="info-label">Kuota/kelas</span>
                            <span class="info-value">{{ $jurusan->kuota ?: '36 Siswa' }}</span>
                        </div>
                    </div>

                    <div class="jurusan-cta-card reveal">
                        <h3>Tertarik Bergabung?</h3>
                        <p>
                            Daftarkan dirimu sekarang di jurusan
                            <strong>{{ $jurusan->nama }}</strong>
                        </p>
                        <a href="{{ route('kontak') }}" class="jurusan-cta-btn">
                            Daftar Sekarang <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>

                    <div class="jurusan-other reveal">
                        <h3>Jurusan Lainnya</h3>
                        <div class="other-jurusan-list">
                            @foreach ($lainnya as $item)
                                <a href="{{ route('jurusan.show', $item->slug) }}" class="other-jurusan-item">
                                    <div class="other-jurusan-logo" style="background: #fff">
                                        <img src="{{ $item->logo_url }}" alt="{{ $item->nama }}" loading="lazy" />
                                    </div>
                                    <div>
                                        <h4>{{ $item->nama }}</h4>
                                        <p>{{ $item->nama_lengkap }}</p>
                                    </div>
                                    <span><i class="fas fa-arrow-right"></i></span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA BAWAH -->
    <section class="cta-section reveal">
        <div class="cta-content">
            <h2>Siap Jadi Bagian dari Kami?</h2>
            <p>Bergabunglah dengan ribuan siswa berprestasi di SMK Al-Madani Garut.</p>
            <a href="{{ route('kontak') }}" class="cta-button">Hubungi Kami <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
@endsection
