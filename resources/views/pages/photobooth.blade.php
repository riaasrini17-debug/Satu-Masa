@extends('layouts.app')

@section('title', 'Photobooth | SatuMasa')
@section('description', 'Temukan layanan Photobooth Stand, Studio, dan Keliling dari SatuMasa untuk momen istimewamu.')

@section('content')
@php
    // Tetap kompatibel dengan config/satumasa.php dari revisi Home.
    // Nomor WA diisi di .env: SATUMASA_WHATSAPP_NUMBER=628xxxxxxxxxx
    $pbWaNumber = preg_replace('/\D+/', '', (string) config('satumasa.whatsapp_number', ''));
    $pbWhatsapp = function (string $message) use ($pbWaNumber): ?string {
        return $pbWaNumber !== '' ? 'https://wa.me/' . $pbWaNumber . '?text=' . rawurlencode($message) : null;
    };

    $pbServices = [
        ['type' => 'stand', 'title' => 'Stand Photobooth', 'short' => 'Praktis dan fleksibel, cocok untuk berbagai acara.', 'image' => 'stand-photobooth.webp', 'icon' => 'bi-shop-window',
            'detail' => 'Konsep photobooth dengan titik foto khusus di venue. Cocok untuk pesta, pernikahan, dan event yang ingin menyediakan area foto untuk tamu.',
            'benefits' => ['Area foto khusus di venue', 'Backdrop sesuai konsep yang dipilih', 'Pilihan properti foto', 'Opsi cetak sesuai paket']],
        ['type' => 'studio', 'title' => 'Studio Photobooth', 'short' => 'Pengalaman foto dengan pencahayaan yang lebih terkontrol.', 'image' => 'studio-photobooth.webp', 'icon' => 'bi-camera',
            'detail' => 'Pengalaman berfoto dengan konsep studio dan pencahayaan lebih terarah untuk hasil potret yang rapi.',
            'benefits' => ['Area foto studio', 'Pengaturan pencahayaan', 'Pilihan background', 'Sesi foto sesuai paket']],
        ['type' => 'keliling', 'title' => 'Photobooth Keliling', 'short' => 'Lebih dekat dengan tamu di berbagai sudut acara.', 'image' => 'keliling-photobooth.webp', 'icon' => 'bi-truck',
            'detail' => 'Photobooth yang lebih fleksibel untuk berinteraksi dengan tamu di lokasi acara, tanpa bergantung pada satu spot foto.',
            'benefits' => ['Konsep foto yang fleksibel', 'Interaksi langsung dengan tamu', 'Cocok untuk acara yang ramai', 'Pilihan hasil foto sesuai paket']],
    ];

    // Nominal dan fasilitas ini adalah contoh sesuai gambar referensi, bukan penawaran resmi.
    $pbPackages = [
        ['name' => 'Paket Basic', 'price' => 1250000, 'image' => 'paket-basic.webp', 'featured' => false,
            'features' => ['Photobooth Stand', 'Backdrop standar', 'Properti foto', 'Cetak foto (±100 lembar)']],
        ['name' => 'Paket Premium', 'price' => 2000000, 'image' => 'paket-premium.webp', 'featured' => true,
            'features' => ['Photobooth Stand / Studio', 'Backdrop tematik premium', 'Properti foto lengkap', 'Cetak foto (±200 lembar)', 'Desain frame custom']],
        ['name' => 'Paket Exclusive', 'price' => 3500000, 'image' => 'paket-exclusive.webp', 'featured' => false,
            'features' => ['Pilihan Stand / Studio / Keliling', 'Backdrop premium & custom', 'Properti foto lengkap', 'Cetak foto (±300 lembar)', 'Desain frame custom']],
    ];
@endphp

<div class="sm-pb-page">

    {{-- 1. HERO --}}
    <section class="sm-pb-hero" aria-labelledby="smPbTitle">
        <div class="container sm-container sm-pb-hero-grid">
            <div class="sm-pb-hero-copy">
                <span class="sm-pb-eyebrow"><i class="bi bi-stars" aria-hidden="true"></i> Layanan Photobooth</span>
                <h1 id="smPbTitle">Abadikan Keseruan Acaramu dengan <span>Photobooth SatuMasa.</span></h1>
                <p>Lengkapi momen spesialmu dengan pengalaman foto yang seru, interaktif, dan berkesan bersama orang-orang terdekat.</p>
                <div class="sm-pb-hero-actions">
                    <a href="#paket-photobooth" class="sm-pb-button sm-pb-button-navy">
                        <i class="bi bi-grid-1x2" aria-hidden="true"></i> Lihat Paket Photobooth <span aria-hidden="true">→</span>
                    </a>
                    <a href="#konsultasi-photobooth" class="sm-pb-button sm-pb-button-outline">
                        <i class="bi bi-calendar-event" aria-hidden="true"></i> Konsultasi Acara <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
            <div class="sm-pb-hero-visual">
                <img src="{{ asset('image/photobooth/hero-photobooth.webp') }}"
                     alt="Ilustrasi booth bunga pastel, kamera, dan cetakan foto SatuMasa"
                     width="1108" height="648" fetchpriority="high">
            </div>
        </div>
    </section>

    {{-- 2. LAYANAN UTAMA --}}
    <section class="sm-pb-section sm-pb-services" id="layanan-photobooth" aria-labelledby="smPbServicesTitle">
        <div class="container sm-container">
            <div class="sm-pb-section-head">
                <span class="sm-pb-eyebrow">Pilih Layanan</span>
                <h2 id="smPbServicesTitle">Jenis Photobooth Sesuai <span>Kebutuhan Acaramu</span></h2>
                <p>Pilih konsep photobooth yang paling cocok untuk venue, jumlah tamu, dan suasana acaramu.</p>
            </div>
            <div class="sm-pb-service-grid">
                @foreach ($pbServices as $service)
                    <article class="sm-pb-service-card sm-pb-service-card--{{ $service['type'] }}">
                        <div class="sm-pb-service-image">
                            <img src="{{ asset('image/photobooth/' . $service['image']) }}"
                                 alt="Ilustrasi {{ $service['title'] }}"
                                 width="568" height="202" loading="lazy">
                        </div>
                        <div class="sm-pb-service-info">
                            <div class="sm-pb-service-icon"><i class="bi {{ $service['icon'] }}" aria-hidden="true"></i></div>
                            <h3>{{ $service['title'] }}</h3>
                            <p>{{ $service['short'] }}</p>
                            <button class="sm-pb-detail-link" type="button"
                                    data-bs-toggle="modal" data-bs-target="#smPbServiceModal"
                                    data-service="{{ $service['type'] }}">
                                Lihat Detail <span aria-hidden="true">→</span>
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. PAKET FAVORIT --}}
    <section class="sm-pb-section sm-pb-packages" id="paket-photobooth" aria-labelledby="smPbPackageTitle">
        <div class="container sm-container">
            <div class="sm-pb-package-shell">
                <div class="sm-pb-packages-head">
                    <div>
                        <span class="sm-pb-eyebrow">Paket Favorit</span>
                        <h2 id="smPbPackageTitle">Paket Photobooth <span>Paling Diminati</span></h2>
                        <p>Bandingkan pilihan paket untuk menyesuaikan kebutuhan acaramu.</p>
                    </div>
                    <a href="{{ route('harga') }}" class="sm-pb-button sm-pb-button-outline sm-pb-all-packages">
                        Lihat Semua Paket <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="sm-pb-package-grid">
                    @foreach ($pbPackages as $package)
                        <article class="sm-pb-package-card {{ $package['featured'] ? 'sm-pb-package-card--popular' : '' }}">
                            @if ($package['featured'])
                                <span class="sm-pb-popular-tag"><i class="bi bi-stars" aria-hidden="true"></i> Paling Populer</span>
                            @endif
                            <img src="{{ asset('image/photobooth/' . $package['image']) }}"
                                 alt="Ilustrasi {{ $package['name'] }}" width="206" height="316" loading="lazy">
                            <div class="sm-pb-package-body">
                                <h3>{{ $package['name'] }}</h3>
                                <strong class="sm-pb-package-price">Rp {{ number_format($package['price'], 0, ',', '.') }}</strong>
                                <ul>
                                    @foreach ($package['features'] as $feature)
                                        <li>{{ $feature }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </article>
                    @endforeach
                </div>
                <p class="sm-pb-price-note">*Harga, jumlah cetakan, dan fasilitas di atas masih contoh desain. Paket resmi mengikuti penawaran SatuMasa.</p>
            </div>
        </div>
    </section>

    {{-- 4. KEUNGGULAN --}}
    <section class="sm-pb-section sm-pb-benefits" aria-label="Keunggulan layanan SatuMasa Photobooth">
        <div class="container sm-container">
            <div class="sm-pb-benefit-grid">
                <div class="sm-pb-benefit"><span><i class="bi bi-camera" aria-hidden="true"></i></span><div><h3>Hasil Foto Berkualitas</h3><p>Pengalaman foto yang rapi dan menyenangkan.</p></div></div>
                <div class="sm-pb-benefit"><span><i class="bi bi-star" aria-hidden="true"></i></span><div><h3>Konsep Fleksibel</h3><p>Sesuaikan konsep dengan tema acaramu.</p></div></div>
                <div class="sm-pb-benefit"><span><i class="bi bi-lightning-charge" aria-hidden="true"></i></span><div><h3>Layanan Praktis</h3><p>Diskusikan kebutuhan acara lebih mudah.</p></div></div>
                <div class="sm-pb-benefit"><span><i class="bi bi-heart" aria-hidden="true"></i></span><div><h3>Pengalaman Berkesan</h3><p>Ciptakan kenangan seru bersama tamu.</p></div></div>
            </div>
        </div>
    </section>

    {{-- 5. KONSULTASI TANPA CTA BESAR ALA COMPANY PROFILE --}}
    <section class="sm-pb-consultation" id="konsultasi-photobooth" aria-labelledby="smPbConsultTitle">
        <div class="container sm-container">
            <div class="sm-pb-consultation-inner">
                <img class="sm-pb-consultation-art" src="{{ asset('image/photobooth/banner-photobooth.webp') }}"
                     alt="Contoh hasil cetak foto photobooth" width="584" height="332" loading="lazy">
                <div class="sm-pb-consultation-copy">
                    <h2 id="smPbConsultTitle">Siap Hadirkan <span>Photobooth</span> di Acaramu?</h2>
                    <p>Konsultasikan pilihan layanan, tanggal, lokasi, dan kebutuhan acaramu bersama SatuMasa.</p>
                </div>
                <div class="sm-pb-consultation-action">
                    @if ($pbWhatsapp('Halo SatuMasa, saya ingin konsultasi layanan photobooth untuk acara saya.'))
                        <a href="{{ $pbWhatsapp('Halo SatuMasa, saya ingin konsultasi layanan photobooth untuk acara saya.') }}"
                           target="_blank" rel="noopener noreferrer" class="sm-pb-button sm-pb-button-navy">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi WhatsApp <span aria-hidden="true">→</span>
                        </a>
                    @else
                        <span class="sm-pb-button sm-pb-button-navy sm-pb-button-disabled" aria-disabled="true" title="Nomor WhatsApp resmi SatuMasa belum diatur">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi WhatsApp
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- MODAL DETAIL LAYANAN --}}
    <div class="modal fade" id="smPbServiceModal" tabindex="-1" aria-labelledby="smPbModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content sm-pb-modal">
                <div class="modal-header">
                    <h2 class="modal-title" id="smPbModalTitle">Detail Layanan Photobooth</h2>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <img id="smPbModalImage" src="{{ asset('image/photobooth/stand-photobooth.webp') }}" alt="Contoh photobooth" width="568" height="202">
                    <p id="smPbModalDescription"></p>
                    <h3>Yang bisa kamu pertimbangkan</h3>
                    <ul id="smPbModalBenefits"></ul>
                    <p class="sm-pb-modal-note">Detail fasilitas dan ketersediaan mengikuti paket yang disepakati.</p>
                </div>
                <div class="modal-footer"><button type="button" class="sm-pb-button sm-pb-button-navy" id="smPbGoPackages" data-bs-dismiss="modal">Lihat Pilihan Paket →</button></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/photobooth.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/photobooth.js') }}" defer></script>
@endpush
