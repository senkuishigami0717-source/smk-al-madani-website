@extends('layouts.site')

@section('title', 'Ekstrakurikuler - SMK Al-Madani Garut')
@section('description', 'Kumpulan ekstrakurikuler SMK Al-Madani Garut - Akademik, Olahraga, Seni, Organisasi, dan Keagamaan.')

@section('content')
    @include('partials.page-header', ['title' => 'Ekstrakurikuler', 'current' => 'Ekstrakurikuler'])

    <!-- INTRO -->
    <section class="section" style="padding-bottom: 20px">
        <div class="section-container" style="text-align: center; max-width: 700px">
            <p class="reveal" style="font-size: 16px; color: var(--text-light); line-height: 1.8">
                Ekstrakurikuler di SMK Al-Madani Garut dirancang untuk mengembangkan
                bakat, minat, dan karakter siswa di luar jam pelajaran. Pilih ekskul
                sesuai passionmu!
            </p>
        </div>
    </section>

    <!-- FILTER -->
    <section class="section" style="padding-top: 10px; padding-bottom: 20px">
        <div class="section-container">
            @php
                $kategoriList = [
                    'akademik' => 'Akademik',
                    'olahraga' => 'Olahraga',
                    'seni' => 'Seni',
                    'organisasi' => 'Organisasi',
                    'keagamaan' => 'Keagamaan',
                    'sosial' => 'Sosial',
                ];
            @endphp
            <div class="berita-filter reveal">
                <a href="{{ route('ekskul.index') }}" class="filter-btn {{ $kategori === '' ? 'active' : '' }}">Semua</a>
                @foreach ($kategoriList as $key => $label)
                    <a href="{{ route('ekskul.index', ['kategori' => $key]) }}" class="filter-btn {{ $kategori === $key ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- GRID EKSKUL -->
    <section class="section" style="padding-top: 20px">
        <div class="section-container">
            <div class="ekskul-grid-full" id="ekskulGrid">
                @forelse ($ekskul as $item)
                    <a
                        href="{{ route('ekskul.show', $item->slug) }}"
                        class="ekskul-card-full reveal"
                        data-kategori="{{ $item->kategori_slug }}"
                    >
                        <div class="ekskul-icon-full {{ $item->logo_gelap ? 'ekskul-icon-full-dark' : '' }}">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama }}" loading="lazy" />
                        </div>
                        <div class="ekskul-info">
                            <span class="ekskul-badge {{ $item->kategori_slug }}">{{ $item->kategori_label }}</span>
                            <h3>{{ $item->nama }}</h3>
                            <p>{{ $item->deskripsi ?: 'Profil ekskul sedang dilengkapi.' }}</p>
                            <span class="ekskul-more">Lihat Detail <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                @empty
                    <div class="berita-kosong">
                        <p><i class="fas fa-running"></i> Tidak ada ekskul di kategori ini.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta-section reveal">
        <div class="cta-content">
            <h2>Tertarik Bergabung?</h2>
            <p>Pilih ekskul favoritmu dan kembangkan bakatmu bersama kami!</p>
            <a href="{{ route('kontak') }}" class="cta-button">Hubungi Kami <i class="fas fa-arrow-right"></i></a>
        </div>
    </section>
@endsection
