@extends('layouts.site')

@section('title', 'Sesi Berakhir - SMK Al-Madani Garut')
@section('description', 'Sesi Anda telah berakhir. Silakan muat ulang halaman.')

@section('content')
    <section class="section">
        <div class="section-container">
            <div class="detail-notfound">
                <div class="notfound-icon"><i class="fas fa-clock-rotate-left"></i></div>
                <h2>419 &mdash; Sesi Berakhir</h2>
                <p>Halaman terlalu lama dibiarkan. Silakan muat ulang halaman lalu coba lagi.</p>
                <div style="display: flex; flex-wrap: wrap; gap: 12px; justify-content: center">
                    <a href="{{ url()->previous() }}" class="map-btn"><i class="fas fa-rotate-right"></i> Muat Ulang</a>
                    <a href="{{ route('home') }}" class="map-btn"><i class="fas fa-home"></i> Beranda</a>
                </div>
            </div>
        </div>
    </section>
@endsection
