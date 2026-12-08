@extends('layouts.site')

@section('title', $berita->judul . ' - SMK Al-Madani Garut')
@section('description', \App\Support\Html::text($berita->ringkasan ?: $berita->konten, 155))
@section('og_type', 'article')
@section('og_image', $berita->gambar_url)

@push('head')
    @php
        $articleSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            'headline' => $berita->judul,
            'description' => \App\Support\Html::text($berita->ringkasan ?: $berita->konten, 155),
            'image' => [$berita->gambar_url],
            'datePublished' => $berita->tanggal?->toIso8601String(),
            'dateModified' => $berita->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $berita->penulis ?: 'Admin SMK Al-Madani',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => $site['name'],
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo.png'),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => url()->current(),
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- ARTIKEL BERITA -->
    <article class="berita-detail" id="beritaDetail">
        <div class="detail-content" id="detailContent">
            <!-- Hero Image -->
            <div class="detail-hero" id="detailHero">
                <img src="{{ $berita->gambar_url }}" alt="{{ $berita->judul }}" />
                <span class="berita-badge">{{ $berita->kategori_label }}</span>
            </div>

            <!-- Body -->
            <div class="detail-body">
                <!-- Breadcrumb -->
                <div class="detail-breadcrumb">
                    <a href="{{ route('home') }}">Beranda</a>
                    <span>/</span>
                    <a href="{{ route('berita.index') }}">Berita</a>
                    <span>/</span>
                    <span>{{ \Illuminate\Support\Str::limit($berita->judul, 30) }}</span>
                </div>

                <!-- Meta -->
                <div class="detail-meta">
                    <span class="detail-meta-item">
                        <i class="far fa-calendar-alt"></i>
                        <span>{{ $berita->tanggal_label }}</span>
                    </span>
                    <span class="detail-meta-item">
                        <i class="fas fa-user"></i>
                        <span>{{ $berita->penulis ?: 'Admin' }}</span>
                    </span>
                    <span class="detail-meta-item">
                        <i class="far fa-clock"></i>
                        <span>{{ $berita->waktu_baca }} menit baca</span>
                    </span>
                </div>

                <!-- Judul -->
                <h1 class="detail-judul">{{ $berita->judul }}</h1>

                <!-- Konten -->
                <div class="detail-konten">
                    {!! \App\Support\Html::clean($berita->konten) !!}
                </div>

                <!-- Share -->
                <div class="detail-share">
                    <span class="share-label">Bagikan:</span>
                    <a href="#" class="share-btn wa" data-share="wa">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <a href="#" class="share-btn fb" data-share="fb">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="#" class="share-btn copy" data-share="copy">
                        <i class="fas fa-link"></i> Copy Link
                    </a>
                </div>

                <!-- Tombol Kembali -->
                <div class="detail-footer">
                    <a href="{{ route('berita.index') }}" class="detail-back-btn"><i class="fas fa-arrow-left"></i> Kembali ke Berita</a>
                </div>
            </div>
        </div>
    </article>

    <!-- BERITA LAINNYA -->
    @if ($lainnya->isNotEmpty())
        <section class="section bg-gray" id="beritaLainnya">
            <div class="section-container">
                <h2 class="section-title reveal">Berita Lainnya</h2>
                <div class="berita-grid" id="beritaLainnyaGrid">
                    @foreach ($lainnya as $item)
                        @include('partials.berita-card', ['berita' => $item, 'ringkasan' => false])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
