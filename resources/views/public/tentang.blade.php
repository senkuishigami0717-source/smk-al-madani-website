@extends('layouts.site')

@section('title', 'Tentang Kami - SMK Al-Madani Garut')
@section('description', \Illuminate\Support\Str::limit(strip_tags($tentang->paragraf), 155))

@section('content')
    @include('partials.page-header', ['title' => 'Tentang Kami', 'current' => 'Tentang'])

    <section class="section">
        <div class="section-container">
            <h2 class="section-title reveal">{{ $tentang->judul }}</h2>
            <div class="about-grid reveal">
                <div class="about-text">
                    @forelse ($tentang->paragraf_list as $paragraf)
                        <p>{{ $paragraf }}</p>
                    @empty
                        <p>Informasi tentang sekolah belum tersedia.</p>
                    @endforelse
                </div>
                <div class="about-img">
                    <img src="{{ $tentang->gambar_url }}" alt="Gedung SMK Al-Madani" class="about-image" />
                </div>
            </div>
        </div>
    </section>

    <section class="section bg-gray">
        <div class="section-container">
            <h2 class="section-title reveal">Visi & Misi</h2>
            <div class="visi-misi-grid">
                <div class="visi-card reveal">
                    <div class="visi-icon">
                        <i class="fas fa-bullseye text-orange-500"></i>
                    </div>
                    <h3>Visi</h3>
                    <p>{{ $tentang->visi }}</p>
                </div>
                <div class="visi-card reveal">
                    <div class="visi-icon">
                        <i class="fas fa-list-check text-blue-500"></i>
                    </div>
                    <h3>Misi</h3>
                    @if (! empty($tentang->misi))
                        <ul>
                            @foreach ($tentang->misi as $misi)
                                <li>{{ $misi }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>Belum ada data misi.</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @if (! empty($tentang->sejarah))
        <section class="section">
            <div class="section-container">
                <h2 class="section-title reveal">Sejarah Singkat</h2>
                <div class="sejarah-grid">
                    @foreach ($tentang->sejarah as $item)
                        <div class="sejarah-item reveal">
                            <div class="sejarah-year">{{ $item['tahun'] ?? '' }}</div>
                            <div class="sejarah-content">
                                <h4>{{ $item['judul'] ?? '' }}</h4>
                                <p>{{ $item['deskripsi'] ?? '' }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (! empty($tentang->fasilitas))
        <section class="section bg-gray">
            <div class="section-container">
                <h2 class="section-title reveal">Fasilitas</h2>
                <div class="fasilitas-grid">
                    @foreach ($tentang->fasilitas as $item)
                        <div class="fasilitas-card reveal">
                            <div class="fasilitas-icon">
                                <i class="fas {{ $item['icon'] ?? 'fa-school' }}" style="color: {{ $item['warna'] ?? '#3b82f6' }}"></i>
                            </div>
                            <h4>{{ $item['nama'] ?? '' }}</h4>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (! empty($tentang->struktur))
        <section class="section">
            <div class="section-container">
                <h2 class="section-title reveal">Struktur Organisasi</h2>
                <div class="struktur-grid">
                    @foreach ($tentang->struktur as $item)
                        <div class="struktur-card reveal">
                            <div class="struktur-avatar" style="background: {{ $item['warna'] ?? '#1e3a8a' }}">{{ $item['inisial'] ?? 'SK' }}</div>
                            <h4>{{ $item['jabatan'] ?? '' }}</h4>
                            <p>{{ $item['keterangan'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="cta-section reveal">
        <div class="cta-content">
            <h2>Ingin Bergabung dengan Kami?</h2>
            <p>
                Daftarkan dirimu sekarang dan jadi bagian dari keluarga besar SMK
                Al-Madani Garut.
            </p>
            <a href="{{ route('kontak') }}" class="cta-button">Hubungi Kami <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
@endsection
