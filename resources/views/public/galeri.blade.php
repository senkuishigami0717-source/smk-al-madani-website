@extends('layouts.site')

@section('title', 'Galeri Kegiatan - SMK Al-Madani Garut')
@section('description', 'Galeri foto kegiatan SMK Al-Madani Garut.')

@section('content')
    @include('partials.page-header', ['title' => 'Galeri Kegiatan', 'current' => 'Galeri'])

    <!-- FILTER KATEGORI -->
    <section class="section" style="padding-bottom: 20px">
        <div class="section-container">
            @php
                $kategoriList = [
                    'akademik' => 'Akademik',
                    'olahraga' => 'Olahraga',
                    'seni' => 'Seni',
                    'kegiatan' => 'Kegiatan',
                    'upacara' => 'Upacara',
                ];
            @endphp
            <div class="berita-filter reveal">
                <a href="{{ route('galeri') }}" class="filter-btn {{ $kategori === '' ? 'active' : '' }}">Semua</a>
                @foreach ($kategoriList as $key => $label)
                    <a href="{{ route('galeri', ['kategori' => $key]) }}" class="filter-btn {{ $kategori === $key ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- GRID GALERI -->
    <section class="section" style="padding-top: 20px">
        <div class="section-container">
            <div class="galeri-grid-full" id="galeriGrid">
                @forelse ($galeri as $item)
                    <div
                        class="galeri-photo reveal"
                        data-kategori="{{ $item->kategori_slug }}"
                        data-lightbox="{{ $item->gambar_url }}"
                        data-caption="{{ $item->judul }}"
                        role="button"
                        tabindex="0"
                    >
                        <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" loading="lazy" />
                        <div class="galeri-overlay">
                            <span class="galeri-category">{{ $item->kategori_label }}</span>
                            <h3>{{ $item->judul }}</h3>
                            <span class="galeri-zoom"><i class="fas fa-search-plus"></i></span>
                        </div>
                    </div>
                @empty
                    <div class="berita-kosong">
                        <p><i class="fas fa-image"></i> Tidak ada foto di kategori ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section reveal">
        <div class="cta-content">
            <h2>Ingin Melihat Sekolah Kami?</h2>
            <p>Jelajahi gedung dan fasilitas SMK Al-Madani Garut melalui Virtual Tour 360°.</p>
            <a href="{{ $site['virtual_tour'] }}" target="_blank" rel="noopener" class="cta-button">
                <i class="fas fa-globe"></i> Virtual Tour
            </a>
        </div>
    </section>

    <!-- LIGHTBOX -->
    <div class="lightbox" id="lightbox">
        <button class="lightbox-close" type="button" aria-label="Tutup">×</button>
        <div class="lightbox-content">
            <img src="" alt="" id="lightboxImg" />
            <div class="lightbox-caption" id="lightboxCaption">Judul Foto</div>
        </div>
    </div>
@endsection
