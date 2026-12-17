@extends('layouts.site')

@section('title', 'Hubungi Kami - SMK Al-Madani Garut')
@section('description', 'Hubungi SMK Al-Madani Garut. Alamat, telepon, email, dan lokasi sekolah.')

@section('content')
    @include('partials.page-header', ['title' => 'Hubungi Kami', 'current' => 'Kontak'])

    <!-- INFO KONTAK -->
    <section class="section">
        <div class="section-container">
            <div class="info-grid">
                <div class="info-card reveal">
                    <div class="info-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <h4>Alamat</h4>
                    <p>{{ $site['address'] }}</p>
                </div>
                <div class="info-card reveal">
                    <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
                    <h4>Telepon</h4>
                    <p>
                        Telp: <a href="tel:{{ preg_replace('/[^0-9+]/', '', $site['phone']) }}">{{ $site['phone'] }}</a><br />
                        WA: <a href="https://wa.me/{{ $site['whatsapp'] }}" target="_blank" rel="noopener">{{ $site['phone_alt'] }}</a><br />
                        HP/WA: <a href="https://wa.me/{{ $site['whatsapp_hp'] }}" target="_blank" rel="noopener">{{ $site['phone_hp'] }}</a>
                    </p>
                </div>
                <div class="info-card reveal">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <h4>Email</h4>
                    <p>
                        @foreach ([$site['email'], $site['email_alt']] as $email)
                            <a href="mailto:{{ $email }}">{!! str_replace('@', '<wbr>@', e($email)) !!}</a>@if (! $loop->last)<br />@endif
                        @endforeach
                    </p>
                </div>
                <div class="info-card reveal">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <h4>Jam Operasional</h4>
                    <p>
                        @foreach ($site['hours'] as $hour)
                            {{ $hour }}@if (! $loop->last)<br />@endif
                        @endforeach
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- FORM & MAPS -->
    <section class="section bg-gray">
        <div class="section-container">
            <h2 class="section-title reveal">Kirim Pesan</h2>
            <div class="kontak-grid reveal">
                <div class="kontak-form-box">
                    @if (session('status'))
                        <div class="form-alert success" role="status">
                            <i class="fas fa-check-circle"></i> {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="form-alert error" role="alert">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form id="kontakForm" action="{{ route('kontak.store') }}" method="POST">
                        @csrf
                        <div class="form-group">
                            <label for="namaInput">Nama Lengkap</label>
                            <input
                                type="text"
                                id="namaInput"
                                name="nama"
                                value="{{ old('nama') }}"
                                placeholder="Masukkan nama lengkap"
                                maxlength="150"
                                required
                            />
                        </div>
                        <div class="form-group">
                            <label for="emailInput">Email</label>
                            <input
                                type="email"
                                id="emailInput"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="nama@email.com"
                                maxlength="100"
                                required
                            />
                        </div>
                        <div class="form-group">
                            <label for="telpInput">Nomor Telepon</label>
                            <input
                                type="tel"
                                id="telpInput"
                                name="telp"
                                value="{{ old('telp') }}"
                                placeholder="08xx-xxxx-xxxx"
                                maxlength="30"
                                required
                            />
                        </div>
                        <div class="form-group">
                            <label for="subjekInput">Subjek</label>
                            <select id="subjekInput" name="subjek" required>
                                <option value="">-- Pilih Subjek --</option>
                                @foreach (['Pendaftaran Siswa Baru', 'Informasi Program Keahlian', 'Kerja Sama Industri', 'Lainnya'] as $subjek)
                                    <option value="{{ $subjek }}" @selected(old('subjek') === $subjek)>{{ $subjek }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pesanInput">Pesan</label>
                            <textarea
                                id="pesanInput"
                                name="pesan"
                                rows="5"
                                placeholder="Tulis pesan Anda di sini..."
                                maxlength="5000"
                                required
                            >{{ old('pesan') }}</textarea>
                        </div>

                        {{-- Honeypot: hidden from real visitors and bots fill it in. --}}
                        <div class="hp-field" aria-hidden="true">
                            <label for="websiteInput">Website</label>
                            <input type="text" id="websiteInput" name="website" tabindex="-1" autocomplete="off" />
                        </div>

                        <button type="submit" class="form-submit">
                            Kirim Pesan <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>

                <div class="kontak-map-box">
                    <h3>Lokasi Kami</h3>
                    <div class="map-wrapper">
                        <iframe
                            src="https://www.google.com/maps?q={{ urlencode($site['maps_query']) }}&output=embed"
                            width="100%"
                            height="400"
                            style="border: 0; border-radius: 16px"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi SMK Al-Madani Garut"
                        ></iframe>
                    </div>
                    <div class="map-action">
                        <a
                            href="https://www.google.com/maps/search/?api=1&query={{ urlencode($site['maps_query']) }}"
                            target="_blank"
                            rel="noopener"
                            class="map-btn"
                        ><i class="fas fa-map-marked-alt"></i> Buka di Google Maps</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SOSMED -->
    <section class="section">
        <div class="section-container">
            <h2 class="section-title reveal">Ikuti Kami</h2>
            <div class="sosmed-grid">
                @foreach ($site['social_channels'] as $key => $channel)
                    @php($socialUrl = $site['socials'][$key] ?? null)
                    @if (filled($socialUrl) && $socialUrl !== '#')
                        <a
                            href="{{ $socialUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="sosmed-card reveal"
                            style="--brand: {{ $channel['brand'] }}"
                            aria-label="{{ $channel['label'] }} {{ $site['name'] }}"
                        >
                            <div class="sosmed-icon"><i class="fab {{ $channel['icon'] }}"></i></div>
                            <h4>{{ $channel['label'] }}</h4>
                            <p>{{ $channel['handle'] }}</p>
                        </a>
                    @endif
                @endforeach
                <a
                    href="https://wa.me/{{ $site['whatsapp'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="sosmed-card reveal"
                    style="--brand: #25d366"
                    aria-label="WhatsApp {{ $site['name'] }}"
                >
                    <div class="sosmed-icon"><i class="fab fa-whatsapp"></i></div>
                    <h4>WhatsApp</h4>
                    <p>{{ $site['phone_alt'] }}</p>
                </a>
                <a
                    href="https://wa.me/{{ $site['whatsapp_hp'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="sosmed-card reveal"
                    style="--brand: #25d366"
                    aria-label="HP/WA {{ $site['name'] }}"
                >
                    <div class="sosmed-icon"><i class="fab fa-whatsapp"></i></div>
                    <h4>HP/WA</h4>
                    <p>{{ $site['phone_hp'] }}</p>
                </a>
            </div>
        </div>
    </section>
@endsection
