<a href="{{ route('berita.show', $berita->slug) }}" class="berita-card reveal">
    <div class="berita-img" style="background-image: url('{{ $berita->gambar_url }}')">
        <span class="berita-badge">{{ $berita->kategori_label }}</span>
    </div>
    <div class="berita-body">
        <span class="berita-date"><i class="far fa-calendar-alt"></i> {{ $berita->tanggal_label }}</span>
        <h3>{{ $berita->judul }}</h3>
        @if ($ringkasan ?? true)
            <p>{{ $berita->ringkasan_text }}</p>
        @endif
        <span class="berita-link">Baca selengkapnya <i class="fas fa-arrow-right"></i></span>
    </div>
</a>
