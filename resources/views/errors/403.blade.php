@extends('layouts.site')

@section('title', 'Akses Ditolak - SMK Al-Madani Garut')
@section('description', 'Anda tidak memiliki izin untuk membuka halaman ini.')

@section('content')
    <section class="section">
        <div class="section-container">
            <div class="detail-notfound">
                <div class="notfound-icon"><i class="fas fa-lock"></i></div>
                <h2>403 &mdash; Akses Ditolak</h2>
                <p>Anda tidak memiliki izin untuk membuka halaman ini. Silakan masuk dengan akun yang sesuai.</p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: center">
                    <a href="{{ route('home') }}" class="map-btn"><i class="fas fa-home"></i> Kembali ke Beranda</a>
                    @guest
                        <a href="{{ route('login') }}" class="map-btn"><i class="fas fa-sign-in-alt"></i> Masuk</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="map-btn"><i class="fas fa-gauge-high"></i> Dashboard</a>
                    @endguest
                </div>
            </div>
        </div>
    </section>
@endsection
