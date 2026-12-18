<footer class="footer">
    <div class="footer-grid">
        <div>
            <h3>SMK AL-MADANI</h3>
            <p>
                Official website sekolah sebagai pusat informasi, publikasi, dan
                komunikasi warga sekolah.
            </p>
            <div class="socials">
                @foreach ($site['social_channels'] as $key => $channel)
                    @php($socialUrl = $site['socials'][$key] ?? null)
                    @if (filled($socialUrl) && $socialUrl !== '#')
                        <a
                            href="{{ $socialUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            title="{{ $channel['label'] }} {{ $site['name'] }}"
                            aria-label="{{ $channel['label'] }} {{ $site['name'] }}"
                            style="--brand: {{ $channel['brand'] }}"
                        ><i class="fab {{ $channel['icon'] }}" aria-hidden="true"></i></a>
                    @endif
                @endforeach
            </div>
        </div>
        <div>
            <h3>Hubungi Kami</h3>
            <p>
                <i class="fas fa-map-marker-alt" style="color: #f97316; margin-right: 8px"></i>
                {{ $site['address_short'] }}
            </p>
            <p>
                <i class="fas fa-phone" style="color: #f97316; margin-right: 8px"></i>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site['phone']) }}">{{ $site['phone'] }}</a>
            </p>
            <p>
                <i class="fab fa-whatsapp" style="color: #f97316; margin-right: 8px"></i>
                <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener noreferrer">WA: {{ $site['phone_alt'] }}</a>
            </p>
            <p>
                <i class="fas fa-mobile-screen-button" style="color: #f97316; margin-right: 8px"></i>
                <a href="https://wa.me/{{ $site['whatsapp_hp'] }}" target="_blank" rel="noopener noreferrer">HP/WA: {{ $site['phone_hp'] }}</a>
            </p>
            <p>
                <i class="fas fa-envelope" style="color: #f97316; margin-right: 8px"></i>
                <a href="mailto:{{ $site['email'] }}">{{ $site['email'] }}</a>
            </p>
        </div>
        <div>
            <div class="cta-box">
                <h4>Punya Pertanyaan?</h4>
                <a
                    class="cta-wa"
                    href="https://wa.me/{{ $site['whatsapp'] }}?text={{ urlencode($site['whatsapp_text']) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                >
                    Hubungi Kami <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        © {{ now()->year }} SMK AL-MADANI • NPSN 69888462 • BERKARYA, KERJA SAMA DAN RASA MEMILIKI
    </div>
</footer>
