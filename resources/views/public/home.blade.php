@extends('layouts.site')

@section('title', 'SMK Al-Madani Garut - Sekolah Menengah Kejuruan Berkarakter, Kuat, dan Cerdas')
@section('description', $site['description'])

@section('loading')
    <div class="loading-screen" id="loadingScreen">
        <div class="loader-content">
            <div class="loader-logo">
                <div class="loader-ring"></div>
                <span>SMK</span>
            </div>
            <h2>SMK AL-MADANI GARUT</h2>
            <p class="loader-sub">Sekolah Menengah Kejuruan</p>
            <div class="loader-bar"><div class="loader-fill"></div></div>
            <p class="loader-text">Memuat website...</p>
        </div>
    </div>
@endsection

@section('content')
    @php
        $heroSlides = ! empty($heroFotos)
            ? $heroFotos
            : [
                ['url' => asset('images/hero-1.jpg'), 'caption' => 'Kegiatan SMK Al-Madani Garut'],
                ['url' => asset('images/hero-2.jpg'), 'caption' => 'Kegiatan SMK Al-Madani Garut'],
                ['url' => asset('images/hero-3.jpg'), 'caption' => 'Kegiatan SMK Al-Madani Garut'],
            ];
    @endphp

    @push('head')
        <link rel="preload" as="image" href="{{ $heroSlides[0]['url'] }}" />
    @endpush

    <!-- HERO -->
    <section class="hero" id="beranda" style="background-image: url('{{ $heroSlides[0]['url'] }}')">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <p class="hero-sub">SELAMAT DATANG DI</p>
            <h1 class="hero-title">SMK AL-MADANI</h1>
            <p class="hero-desc">Berkarya, Bekerja sama, Rasa Memiliki</p>
            <a href="#layanan" class="hero-btn">Lihat Selengkapnya <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="hero-dots">
            @foreach ($heroSlides as $index => $slide)
                <button
                    type="button"
                    class="dot {{ $index === 0 ? 'active' : '' }}"
                    data-bg="{{ $slide['url'] }}"
                    aria-label="Tampilkan foto {{ $index + 1 }}: {{ $slide['caption'] ?: 'Kegiatan SMK Al-Madani Garut' }}"
                    @if ($index === 0) aria-current="true" @endif
                ></button>
            @endforeach
        </div>
    </section>

    <!-- STATISTIK -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-label" style="color: #3b82f6">SISWA</span>
                <span class="stat-value" data-target="{{ $statistik->siswa }}">0</span>
            </div>
            <div class="stat-item">
                <span class="stat-label" style="color: #22c55e">GURU / STAFF</span>
                <span class="stat-value" data-target="{{ $statistik->guru }}">0</span>
            </div>
            <div class="stat-item">
                <span class="stat-label" style="color: #a855f7">PROGRAM KEAHLIAN</span>
                <span class="stat-value" data-target="{{ $statistik->program }}">0</span>
            </div>
            <div class="stat-item">
                <span class="stat-label" style="color: #f97316">KELAS</span>
                <span class="stat-value" data-target="{{ $statistik->kelas }}">0</span>
            </div>
        </div>
    </section>

    <!-- LAYANAN -->
    <section class="section" id="layanan">
        <h2 class="section-title reveal">LAYANAN DIGITAL SMK AL-MADANI</h2>
        <div class="services-grid">
            <div class="service-card reveal">
                <div class="service-icon" style="color: #22c55e">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3 style="color: #22c55e">ABSENSI DIGITAL</h3>
                <p>Lakukan absensi dengan mudah dan cepat</p>
                <span class="arrow"><i class="fas fa-arrow-right"></i></span>
            </div>
            <div class="service-card reveal">
                <div class="service-icon" style="color: #f97316">
                    <i class="fas fa-globe"></i>
                </div>
                <h3 style="color: #f97316">SPMB</h3>
                <p>Pendaftaran peserta didik baru secara online</p>
                <span class="arrow"><i class="fas fa-arrow-right"></i></span>
            </div>
            <div class="service-card reveal">
                <div class="service-icon" style="color: #3b82f6">
                    <i class="fas fa-book-open"></i>
                </div>
                <h3 style="color: #3b82f6">INFORMASI KEGIATAN</h3>
                <p>Lihat pengumuman dan kegiatan sekolah terbaru</p>
                <span class="arrow"><i class="fas fa-arrow-right"></i></span>
            </div>
            <div class="service-card reveal">
                <div class="service-icon" style="color: #eab308">
                    <i class="fas fa-book"></i>
                </div>
                <h3 style="color: #eab308">PERPUSTAKAAN DIGITAL</h3>
                <p>Cari dan pinjam buku secara online</p>
                <span class="arrow"><i class="fas fa-arrow-right"></i></span>
            </div>
        </div>
    </section>

    <!-- SAMBUTAN -->
    <section class="section bg-gray">
        <div class="principal">
            <div class="principal-photo reveal">
                <div class="photo-layer layer-1"></div>
                <div class="photo-layer layer-2"></div>
                <div class="photo-main">
                    <img src="{{ $tentang->foto_kepsek_url }}" alt="Kepala Sekolah" loading="lazy" decoding="async" />
                </div>
            </div>
            <div class="principal-text reveal">
                <div class="label-wrap">
                    <span class="label-line"></span>
                    <span class="label">SAMBUTAN KEPALA SEKOLAH</span>
                </div>
                <h2>Selamat datang di website resmi SMK AL-MADANI GARUT.</h2>
                <p>
                    Assalamualaikum warahmatullahi wabarakatuh. Puji syukur kita
                    panjatkan ke hadirat Allah SWT. Website ini kami hadirkan sebagai
                    pusat informasi, publikasi, dan komunikasi bagi seluruh warga
                    sekolah.
                </p>
                <p>
                    Semoga website ini bermanfaat bagi siswa, orang tua, dan masyarakat
                    umum.
                </p>
            </div>
        </div>
    </section>

    <!-- PROGRAM -->
    <section class="section" id="program">
        <h2 class="section-title reveal">Program Keahlian</h2>
        <div class="programs-grid">
            @foreach ($jurusan as $item)
                <div class="program-card reveal">
                    <div class="program-img">
                        <img src="{{ $item->hero_url }}" alt="Program {{ $item->nama }}" class="program-image" loading="lazy" decoding="async" />
                    </div>
                    <div class="program-body">
                        <div class="program-header">
                            <div class="program-logo">
                                <img src="{{ $item->logo_url }}" alt="Logo {{ $item->nama }}" loading="lazy" decoding="async" />
                            </div>
                            <h3>{{ $item->nama }}</h3>
                        </div>
                        <p>{{ $item->nama_lengkap }}</p>
                        <a href="{{ route('jurusan.show', $item->slug) }}" class="program-btn">Pelajari lebih lanjut <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <!-- EKSKUL -->
    <section class="section bg-gray" id="ekskul">
        <h2 class="section-title reveal">Ekstrakurikuler</h2>
        <div class="ekskul-grid" id="ekskulGridHome">
            @foreach ($ekskul as $item)
                <div class="ekskul-card reveal">
                    <div class="ekskul-icon {{ $item->logo_gelap ? 'ekskul-icon-dark' : '' }}"><img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" loading="lazy" decoding="async" /></div>
                    <div>
                        <h4>{{ $item->nama }}</h4>
                        <p>{{ $item->kategori }}</p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="berita-more-wrap reveal">
            <a href="{{ route('ekskul.index') }}" class="berita-more-btn">
                <span>Lihat Semua Ekskul</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- BERITA -->
    <section class="section" id="berita">
        <h2 class="section-title reveal">Berita & Pengumuman</h2>
        <div class="berita-grid" id="beritaGridHome">
            @forelse ($berita as $item)
                @include('partials.berita-card', ['berita' => $item])
            @empty
                <p class="empty-state">Belum ada berita yang dipublikasikan.</p>
            @endforelse
        </div>

        <div class="berita-more-wrap reveal">
            <a href="{{ route('berita.index') }}" class="berita-more-btn">
                <span>Lihat Semua Berita</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- GALERI -->
    <section class="section bg-gray" id="galeri">
        <h2 class="section-title reveal">Galeri Kegiatan</h2>
        <div class="galeri-grid" id="galeriGridHome">
            @forelse ($galeri as $item)
                <div class="galeri-item reveal" style="background-image: url('{{ $item->gambar_url }}')">
                    <span>{{ $item->judul }}</span>
                </div>
            @empty
                <p class="empty-state">Belum ada foto galeri.</p>
            @endforelse
        </div>

        <div class="berita-more-wrap reveal">
            <a href="{{ route('galeri') }}" class="berita-more-btn">
                <span>Lihat Semua Galeri</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </section>

    <!-- TESTIMONI -->
    @if ($testimoni->isNotEmpty())
        <section class="section" id="testimoni">
            <h2 class="section-title reveal">Testimoni Alumni</h2>
            <div class="testimoni-grid">
                @foreach ($testimoni as $item)
                    <div class="testimoni-card reveal">
                        <div class="testimoni-quote">"</div>
                        <p>{!! nl2br(e($item->isi)) !!}</p>
                        <div class="testimoni-author">
                            @if ($item->foto_url)
                                <div class="testimoni-avatar">
                                    <img src="{{ $item->foto_url }}" alt="Foto {{ $item->nama }}" loading="lazy" decoding="async" />
                                </div>
                            @else
                                <div class="testimoni-avatar" style="background: {{ $item->warna }}">{{ $item->inisial }}</div>
                            @endif
                            <div>
                                <h4>{{ $item->nama }}</h4>
                                <span>{{ $item->keterangan }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- GURU & STAFF -->
    <section class="section bg-gray">
        <h2 class="section-title reveal">Guru & Staff</h2>

        <div class="guru-slider-wrapper">
            <button class="guru-nav guru-prev" id="guruPrev" title="Sebelumnya" type="button">
                <i class="fas fa-chevron-left"></i>
            </button>
            <div class="guru-slider" id="guruSlider">
                @foreach ($guru as $item)
                    <div class="guru-card">
                        <div class="guru-photo"><img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" loading="lazy" decoding="async" /></div>
                        <h4>{{ $item->nama }}</h4>
                        <p>{{ $item->jabatan }}</p>
                    </div>
                @endforeach
            </div>
            <button class="guru-nav guru-next" id="guruNext" title="Selanjutnya" type="button">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </section>
@endsection
