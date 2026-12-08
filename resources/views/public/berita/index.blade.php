@extends('layouts.site')

@section('title', 'Berita & Pengumuman - SMK Al-Madani Garut')
@section('description', 'Kumpulan berita, pengumuman, prestasi, dan kegiatan SMK Al-Madani Garut.')

@section('content')
    @include('partials.page-header', ['title' => 'Berita & Pengumuman', 'current' => 'Berita'])

    <!-- FILTER KATEGORI -->
    <section class="section" style="padding-bottom: 20px">
        <div class="section-container">
            @php
                $kategoriList = [
                    'PENGUMUMAN' => 'Pengumuman',
                    'PRESTASI' => 'Prestasi',
                    'KEGIATAN' => 'Kegiatan',
                    'AKADEMIK' => 'Akademik',
                ];
                $search = request('q');
            @endphp
            <div class="berita-filter reveal">
                <a href="{{ route('berita.index', array_filter(['q' => $search])) }}" class="filter-btn {{ $kategori === '' ? 'active' : '' }}">Semua</a>
                @foreach ($kategoriList as $key => $label)
                    <a href="{{ route('berita.index', array_filter(['kategori' => $key, 'q' => $search])) }}" class="filter-btn {{ $kategori === $key ? 'active' : '' }}">{{ $label }}</a>
                @endforeach
            </div>

            @if (filled($search))
                <p class="search-result-note">
                    Hasil pencarian untuk <strong>"{{ $search }}"</strong>.
                    <a href="{{ route('berita.index', array_filter(['kategori' => $kategori ?: null])) }}">Hapus pencarian</a>
                </p>
            @endif
        </div>
    </section>

    <!-- SEMUA BERITA -->
    <section class="section" style="padding-top: 20px">
        <div class="section-container">
            <div class="berita-grid berita-grid-full" id="beritaGrid">
                @forelse ($berita as $item)
                    @include('partials.berita-card', ['berita' => $item, 'ringkasan' => true])
                @empty
                    <div class="berita-kosong">
                        <p><i class="fas fa-newspaper"></i> Tidak ada berita di kategori ini.</p>
                    </div>
                @endforelse
            </div>

            @include('partials.pagination', ['paginator' => $berita])
        </div>
    </section>
@endsection
