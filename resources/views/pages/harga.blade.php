@extends('layouts.app')

@section('title', 'Harga & Paket | SatuMasa')
@section('description', 'Bandingkan pilihan paket undangan digital dan photobooth SatuMasa untuk momen spesialmu.')

@section('content')
@php
    // Nomor WhatsApp dibaca dari config/satumasa.php (jika sudah dipasang).
    // Isi SATUMASA_WHATSAPP_NUMBER di .env untuk mengaktifkan tombol pesan.
    $priceWa = preg_replace('/\D+/', '', (string) config('satumasa.whatsapp_number', ''));
    $priceWaLink = function (string $message) use ($priceWa): ?string {
        return $priceWa ? 'https://wa.me/' . $priceWa . '?text=' . rawurlencode($message) : null;
    };

    // Paket/harga berikut adalah data MOCKUP dari desain referensi, bukan harga resmi.
    $invitationPackages = [
        [
            'name' => 'Paket Basic', 'price' => 25000, 'tagline' => 'Cocok untuk undangan praktis dan ekonomis.',
            'icon' => 'bi-flower1', 'theme' => 'basic', 'featured' => false,
            'features' => ['1 template pilihan', 'Informasi acara lengkap', 'Link undangan siap dibagikan', 'Revisi maksimal 1 kali'],
        ],
        [
            'name' => 'Paket Premium', 'price' => 35000, 'tagline' => 'Pilihan fitur lengkap dengan tampilan elegan.',
            'icon' => 'bi-gem', 'theme' => 'premium', 'featured' => true,
            'features' => ['1 template pilihan', 'Informasi acara lengkap', 'Countdown & galeri foto', 'Musik latar (opsional)', 'Revisi maksimal 2 kali'],
        ],
        [
            'name' => 'Paket Exclusive', 'price' => 50000, 'tagline' => 'Lebih personal dengan fitur dan desain custom.',
            'icon' => 'bi-stars', 'theme' => 'exclusive', 'featured' => false,
            'features' => ['Desain custom sesuai tema', 'Informasi acara lengkap', 'Countdown, galeri & RSVP tamu', 'Musik latar (opsional)', 'Revisi maksimal 3 kali'],
        ],
    ];

    $photoboothPackages = [
        [
            'name' => 'Paket Stand', 'price' => 1250000, 'tagline' => 'Untuk acara indoor maupun outdoor berskala kecil.',
            'icon' => 'bi-shop-window', 'theme' => 'basic', 'featured' => false,
            'features' => ['Booth tematik', 'Properti foto lengkap', 'Hasil foto berkualitas', 'Contoh cetak ±100 lembar'],
        ],
        [
            'name' => 'Paket Studio', 'price' => 2000000, 'tagline' => 'Pengalaman foto dengan kualitas studio yang profesional.',
            'icon' => 'bi-camera', 'theme' => 'premium', 'featured' => true,
            'features' => ['Backdrop premium', 'Pencahayaan optimal', 'Hasil foto berkualitas', 'Contoh cetak ±200 lembar', 'Desain frame custom'],
        ],
        [
            'name' => 'Paket Keliling', 'price' => 3500000, 'tagline' => 'Layanan photobooth fleksibel di berbagai lokasi acara.',
            'icon' => 'bi-camera-reels', 'theme' => 'exclusive', 'featured' => false,
            'features' => ['Tim fotografer interaktif', 'Foto langsung untuk tamu', 'Hasil foto berkualitas', 'Contoh cetak ±300 lembar', 'Cocok untuk acara ramai'],
        ],
    ];
@endphp

<div class="sm-pr-page">
    {{-- 1. HERO --}}
    <section class="sm-pr-hero" aria-labelledby="smPriceTitle">
        <div class="container sm-container sm-pr-hero-grid">
            <div class="sm-pr-hero-copy">
                <span class="sm-pr-eyebrow"><i class="bi bi-stars" aria-hidden="true"></i> Harga &amp; Paket</span>
                <h1 id="smPriceTitle">Pilih Paket Sesuai Kebutuhan <em>Acaramu</em></h1>
                <p>Temukan paket untuk undangan digital maupun photobooth. Praktis, fleksibel, dan bisa disesuaikan dengan kebutuhan momen spesialmu.</p>
                <div class="sm-pr-hero-perks" aria-label="Kelebihan layanan">
                    <span><i class="bi bi-shield-check" aria-hidden="true"></i> Pilihan Harga</span>
                    <span><i class="bi bi-sliders" aria-hidden="true"></i> Bisa Custom</span>
                    <span><i class="bi bi-lightning-charge" aria-hidden="true"></i> Proses Praktis</span>
                </div>
            </div>
            <div class="sm-pr-hero-visual">
                <img src="{{ asset('image/harga/hero-harga.png') }}"
                     alt="Ilustrasi undangan digital di HP, kamera, dan foto photobooth"
                     width="529" height="290" fetchpriority="high">
            </div>
        </div>
    </section>

    {{-- 2. PILIH KATEGORI: KEDUA JENIS PAKET TETAP TERLIHAT DI HALAMAN --}}
    <nav class="sm-pr-category-nav container sm-container" aria-label="Pilihan kategori paket">
        <a href="#paket-undangan" class="sm-pr-switch is-active" data-price-target="paket-undangan">
            <i class="bi bi-envelope" aria-hidden="true"></i> Paket Undangan Digital
        </a>
        <a href="#paket-photobooth" class="sm-pr-switch" data-price-target="paket-photobooth">
            <i class="bi bi-camera" aria-hidden="true"></i> Paket Photobooth
        </a>
    </nav>

    {{-- 3. PAKET UNDANGAN DIGITAL --}}
    <section class="sm-pr-section" id="paket-undangan" aria-labelledby="smInvitationHeading">
        <div class="container sm-container">
            <div class="sm-pr-section-heading">
                <span class="sm-pr-section-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                <div>
                    <h2 id="smInvitationHeading">Paket Undangan Digital</h2>
                    <p>Pilih paket sesuai kebutuhan undangan dan tingkat personalisasimu.</p>
                </div>
            </div>

            <div class="sm-pr-package-grid">
                @foreach ($invitationPackages as $package)
                    <article class="sm-pr-package-card sm-pr-package-card--{{ $package['theme'] }}">
                        @if ($package['featured'])
                            <span class="sm-pr-popular"><i class="bi bi-star-fill" aria-hidden="true"></i> Paling Populer</span>
                        @endif
                        <i class="bi {{ $package['icon'] }} sm-pr-card-decoration" aria-hidden="true"></i>
                        <div class="sm-pr-package-top">
                            <h3>{{ $package['name'] }}</h3>
                            <p>{{ $package['tagline'] }}</p>
                        </div>
                        <strong class="sm-pr-price">Rp {{ number_format($package['price'], 0, ',', '.') }}</strong>
                        <ul class="sm-pr-feature-list">
                            @foreach ($package['features'] as $feature)
                                <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ $feature }}</li>
                            @endforeach
                        </ul>
                        @php
                            $packageUrl = $priceWaLink('Halo SatuMasa, saya tertarik dengan ' . $package['name'] . ' Undangan Digital. Boleh minta informasi lebih lanjut?');
                        @endphp
                        @if ($packageUrl)
                            <a class="sm-pr-package-button" href="{{ $packageUrl }}" target="_blank" rel="noopener noreferrer">
                                Pilih Paket <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        @else
                            <a class="sm-pr-package-button" href="{{ route('undangan') }}">
                                Lihat Template <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 4. PAKET PHOTOBOOTH --}}
    <section class="sm-pr-section sm-pr-section--photo" id="paket-photobooth" aria-labelledby="smPhotoboothHeading">
        <div class="container sm-container">
            <div class="sm-pr-section-heading">
                <span class="sm-pr-section-icon sm-pr-section-icon--blue"><i class="bi bi-camera" aria-hidden="true"></i></span>
                <div>
                    <h2 id="smPhotoboothHeading">Paket Photobooth</h2>
                    <p>Pilih paket sesuai kebutuhan acara, jumlah tamu, dan konsep venue.</p>
                </div>
            </div>

            <div class="sm-pr-package-grid">
                @foreach ($photoboothPackages as $package)
                    <article class="sm-pr-package-card sm-pr-package-card--{{ $package['theme'] }}">
                        @if ($package['featured'])
                            <span class="sm-pr-popular"><i class="bi bi-star-fill" aria-hidden="true"></i> Paling Populer</span>
                        @endif
                        <i class="bi {{ $package['icon'] }} sm-pr-card-decoration" aria-hidden="true"></i>
                        <div class="sm-pr-package-top">
                            <h3>{{ $package['name'] }}</h3>
                            <p>{{ $package['tagline'] }}</p>
                        </div>
                        <strong class="sm-pr-price">Rp {{ number_format($package['price'], 0, ',', '.') }}</strong>
                        <ul class="sm-pr-feature-list">
                            @foreach ($package['features'] as $feature)
                                <li><i class="bi bi-check-circle-fill" aria-hidden="true"></i> {{ $feature }}</li>
                            @endforeach
                        </ul>
                        @php
                            $packageUrl = $priceWaLink('Halo SatuMasa, saya tertarik dengan ' . $package['name'] . ' Photobooth. Boleh minta informasi lebih lanjut?');
                        @endphp
                        @if ($packageUrl)
                            <a class="sm-pr-package-button" href="{{ $packageUrl }}" target="_blank" rel="noopener noreferrer">
                                Pilih Paket <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        @else
                            <a class="sm-pr-package-button" href="{{ route('photobooth') }}">
                                Lihat Layanan <i class="bi bi-arrow-right" aria-hidden="true"></i>
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>

            <p class="sm-pr-disclaimer">
                <i class="bi bi-info-circle" aria-hidden="true"></i>
                Nominal harga dan fasilitas di halaman ini masih <strong>contoh desain</strong>, bukan penawaran resmi. Sesuaikan sebelum dipublikasikan.
            </p>
        </div>
    </section>

    {{-- 5. KEUNGGULAN RINGKAS --}}
    <section class="sm-pr-benefits" aria-label="Keunggulan SatuMasa">
        <div class="container sm-container sm-pr-benefits-grid">
            <div class="sm-pr-benefit"><span><i class="bi bi-image" aria-hidden="true"></i></span><p><strong>Desain Modern &amp; Estetik</strong><br>Tampilan menarik dan rapi</p></div>
            <div class="sm-pr-benefit"><span><i class="bi bi-sliders" aria-hidden="true"></i></span><p><strong>Bisa Disesuaikan</strong><br>Dengan tema acaramu</p></div>
            <div class="sm-pr-benefit"><span><i class="bi bi-link-45deg" aria-hidden="true"></i></span><p><strong>Mudah Dibagikan</strong><br>Untuk undangan digital</p></div>
            <div class="sm-pr-benefit"><span><i class="bi bi-phone" aria-hidden="true"></i></span><p><strong>Nyaman Diakses</strong><br>Di berbagai perangkat</p></div>
        </div>
    </section>

    {{-- 6. CARA MEMESAN --}}
    <section class="sm-pr-steps" aria-labelledby="smPriceStepsTitle">
        <div class="container sm-container">
            <div class="sm-pr-centered-heading">
                <span class="sm-pr-pill">Cara Memesan</span>
                <h2 id="smPriceStepsTitle">Pesan Paket dalam <em>3 Langkah Mudah</em></h2>
            </div>
            <div class="sm-pr-steps-grid">
                <div class="sm-pr-step"><span class="sm-pr-step-icon"><i class="bi bi-hand-index-thumb" aria-hidden="true"></i><small>01</small></span><div><h3>Pilih Layanan</h3><p>Tentukan paket undangan digital atau photobooth.</p></div></div>
                <div class="sm-pr-step"><span class="sm-pr-step-icon"><i class="bi bi-chat-dots" aria-hidden="true"></i><small>02</small></span><div><h3>Konsultasi &amp; Atur Detail</h3><p>Diskusikan tema, tanggal, dan kebutuhan acara.</p></div></div>
                <div class="sm-pr-step"><span class="sm-pr-step-icon"><i class="bi bi-check-circle" aria-hidden="true"></i><small>03</small></span><div><h3>Konfirmasi &amp; Siap Acara</h3><p>Sepakati detail pemesanan dan persiapkan acaramu.</p></div></div>
            </div>
        </div>
    </section>

    {{-- 7. FAQ --}}
    <section class="sm-pr-faq" aria-labelledby="smPriceFaqTitle">
        <div class="container sm-container sm-pr-faq-grid">
            <div class="sm-pr-faq-intro">
                <span class="sm-pr-question-art" aria-hidden="true"><b>?</b><b>?</b></span>
                <div><h2 id="smPriceFaqTitle">Pertanyaan<br>yang Sering <em>Ditanyakan</em></h2><p>Temukan jawaban untuk pertanyaan seputar harga, paket, dan layanan SatuMasa.</p></div>
            </div>
            <div class="accordion sm-pr-accordion" id="smPriceFAQ">
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#smPriceFaq1" aria-expanded="false" aria-controls="smPriceFaq1">Apa perbedaan paket undangan digital dan photobooth?</button></h3>
                    <div id="smPriceFaq1" class="accordion-collapse collapse" data-bs-parent="#smPriceFAQ"><div class="accordion-body">Undangan digital digunakan untuk membagikan informasi acara melalui tautan, sedangkan photobooth menyediakan pengalaman foto di acara. Paket dan fasilitasnya berbeda sesuai kebutuhan.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#smPriceFaq2" aria-expanded="false" aria-controls="smPriceFaq2">Apakah bisa request desain sesuai tema sendiri?</button></h3>
                    <div id="smPriceFaq2" class="accordion-collapse collapse" data-bs-parent="#smPriceFAQ"><div class="accordion-body">Bisa dibicarakan saat konsultasi. Pilihan personalisasi bergantung pada jenis layanan dan paket yang nantinya disepakati.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#smPriceFaq3" aria-expanded="false" aria-controls="smPriceFaq3">Berapa lama proses pengerjaan setelah pemesanan?</button></h3>
                    <div id="smPriceFaq3" class="accordion-collapse collapse" data-bs-parent="#smPriceFAQ"><div class="accordion-body">Waktu pengerjaan bergantung pada paket, revisi, dan jadwal acara. Tim SatuMasa dapat mengonfirmasikan estimasinya ketika menerima detail kebutuhanmu.</div></div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#smPriceFaq4" aria-expanded="false" aria-controls="smPriceFaq4">Bagaimana cara melakukan pemesanan?</button></h3>
                    <div id="smPriceFaq4" class="accordion-collapse collapse" data-bs-parent="#smPriceFAQ"><div class="accordion-body">Pilih paket yang sesuai, kemudian hubungi SatuMasa melalui WhatsApp resmi untuk mendiskusikan detail dan konfirmasi pemesanan.</div></div>
                </div>
            </div>
        </div>
    </section>

    {{-- 8. BANNER KONSULTASI --}}
    <section class="sm-pr-consult" aria-labelledby="smPriceConsultTitle">
        <div class="container sm-container">
            <div class="sm-pr-consult-inner">
                <img src="{{ asset('image/harga/banner-harga.png') }}" width="233" height="152" loading="lazy" alt="Ilustrasi undangan bunga pastel">
                <div class="sm-pr-consult-copy">
                    <h2 id="smPriceConsultTitle">Masih Bingung <em>Pilih Paket?</em></h2>
                    <p>Konsultasikan kebutuhan acaramu bersama SatuMasa, supaya kamu bisa memilih paket yang sesuai.</p>
                </div>
                @php $generalWa = $priceWaLink('Halo SatuMasa, saya ingin konsultasi pilihan paket untuk acara saya.'); @endphp
                @if ($generalWa)
                    <a class="sm-pr-consult-button" href="{{ $generalWa }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi WhatsApp <i class="bi bi-arrow-right" aria-hidden="true"></i></a>
                @else
                    <span class="sm-pr-consult-button sm-pr-consult-button--disabled" title="Nomor WhatsApp resmi belum diatur"><i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi WhatsApp</span>
                @endif
            </div>
        </div>
    </section>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/harga.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('js/harga.js') }}" defer></script>
@endpush
