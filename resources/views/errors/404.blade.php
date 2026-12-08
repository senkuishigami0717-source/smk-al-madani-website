@extends('layouts.site')

@section('title', 'Halaman Tidak Ditemukan - SMK Al-Madani Garut')
@section('description', 'Halaman yang Anda cari tidak ditemukan atau sudah dipindahkan.')

@section('content')
    <section class="section">
        <div class="section-container">
            <div class="detail-notfound">
                <div class="notfound-icon"><i class="fas fa-compass"></i></div>
                <h2>404 &mdash; Halaman Tidak Ditemukan</h2>
                <p>
                    Maaf, halaman yang Anda cari tidak tersedia atau sudah dipindahkan.
                    Silakan kembali ke beranda atau lihat berita terbaru kami.
                </p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: center">
                    <a href="{{ route('home') }}" class="map-btn"><i class="fas fa-home"></i> Kembali ke Beranda</a>
                    <a href="{{ route('berita.index') }}" class="map-btn"><i class="fas fa-newspaper"></i> Lihat Berita</a>
                </div>
            </div>
        </div>
    </section>
@endsection
