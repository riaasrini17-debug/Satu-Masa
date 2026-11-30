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

    // Harga dan fasilitas contoh mengikuti mockup, bukan penawaran resmi.
    $invitationPackages = [
        ['name'=>'Basic','price'=>99000,'tagline'=>'Cocok untuk acara sederhana','icon'=>'envelope-paper-heart','featured'=>false,'features'=>['Template pilihan (50+ desain)','Informasi acara lengkap','Galeri foto (maks. 10 foto)','Buku tamu digital']],
        ['name'=>'Premium','price'=>149000,'tagline'=>'Fitur lebih lengkap & interaktif','icon'=>'envelope-open-heart','featured'=>true,'features'=>['Semua fitur Basic','Request lagu (playlist)','QR Check-In tamu','Custom urutan & layout','Kartu ucapan digital']],
        ['name'=>'Ultimate','price'=>199000,'tagline'=>'Paling lengkap & fleksibel','icon'=>'gem','featured'=>false,'features'=>['Semua fitur Premium','Custom desain (sesuai request)','Unlimited galeri foto','Kartu ATM / E-Wallet hadiah','Revisi desain hingga 3x']],
    ];
    $photoboothPackages = [
        ['name'=>'Stand Frame','price'=>750000,'image'=>'stand-blue.webp','featured'=>false,'features'=>['Setup photobooth standard','Background & frame','Foto digital (QR download)','Operator selama acara']],
        ['name'=>'Studio','price'=>1250000,'image'=>'studio-blue.webp','featured'=>true,'features'=>['Foto dengan pencahayaan studio','Background custom (tema acara)','Foto digital & cetak (hingga 200 lembar)','Operator & perlengkapan lengkap']],
        ['name'=>'Keliling','price'=>1750000,'image'=>'keliling-blue.webp','featured'=>false,'features'=>['Photobooth mobile (fleksibel di lokasi)','Kamera + iPad + live print','Cetak foto di tempat (hingga 300 lembar)','Galeri foto digital (link/QR)']],
    ];
    $addons = [
        ['music-note-beamed','Request Lagu','Rp 20.000'],
        ['qr-code','QR Check-In','Rp 25.000'],
        ['credit-card','Kartu ATM / Hadiah','Rp 25.000'],
        ['pencil','Custom Desain','Mulai Rp 50.000'],
        ['printer','Cetak Undangan','Mulai Rp 3.000/lembar'],
    ];
@endphp
<div class="sm-pr-page">
    <section class="sm-pr-hero" aria-labelledby="smPriceTitle">
        <div class="container sm-container">
            <nav class="sm-pr-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><i class="bi bi-chevron-right"></i><span>Harga &amp; Paket</span></nav>
            <div class="sm-pr-hero-grid">
                <div class="sm-pr-hero-copy">
                    <span class="sm-pr-eyebrow"><i class="bi bi-envelope"></i> Harga &amp; Paket</span>
                    <h1 id="smPriceTitle">Pilih Paket Sesuai<br>Kebutuhan Acaramu</h1>
                    <p>Temukan paket terbaik untuk undangan digital dan photobooth, mulai dari yang hemat hingga lengkap dengan berbagai pilihan fitur menarik.</p>
                </div>
                <div class="sm-pr-hero-visual"><img src="{{ asset('image/harga/hero-blue.webp') }}" alt="Laptop undangan digital dan perangkat photobooth" fetchpriority="high"></div>
            </div>
        </div>
    </section>
    <nav class="sm-pr-category-nav" aria-label="Pilihan kategori paket">
        <a href="#paket-undangan" class="sm-pr-switch is-active" data-price-target="paket-undangan" aria-current="location"><i class="bi bi-envelope"></i> Undangan Digital</a>
        <a href="#paket-photobooth" class="sm-pr-switch" data-price-target="paket-photobooth"><i class="bi bi-camera"></i> Photobooth</a>
    </nav>
    @foreach ([['paket-undangan','Paket Undangan Digital','Pilih paket undangan digital dengan fitur yang sesuai untuk momen spesialmu.',$invitationPackages,'undangan'],['paket-photobooth','Paket Photobooth','Pilih paket photobooth sesuai skala dan konsep acaramu.',$photoboothPackages,'photobooth']] as [$section,$heading,$subtitle,$packages,$fallback])
        <section class="sm-pr-section" id="{{ $section }}" aria-labelledby="{{ $section }}-title">
            <div class="container sm-container">
                <div class="sm-pr-heading"><h2 id="{{ $section }}-title">{{ $heading }}</h2><p>{{ $subtitle }}</p></div>
                <div class="sm-pr-package-grid">
                    @foreach ($packages as $package)
                        <article class="sm-pr-package-card {{ $package['featured'] ? 'sm-pr-popular-card' : '' }} {{ $fallback === 'photobooth' ? 'sm-pr-photo-card' : '' }}">
                            @if ($package['featured'])<span class="sm-pr-popular"><i class="bi bi-star-fill"></i> Paling Populer</span>@endif
                            @if ($fallback === 'photobooth')
                                <img class="sm-pr-package-image" src="{{ asset('image/photobooth/' . $package['image']) }}" alt="{{ $package['name'] }} Photobooth" loading="lazy">
                            @else
                                <div class="sm-pr-package-top"><i class="bi bi-{{ $package['icon'] }} sm-pr-decoration" aria-hidden="true"></i><h3>{{ $package['name'] }}</h3><p>{{ $package['tagline'] }}</p></div>
                            @endif
                            <div class="sm-pr-package-body">
                                @if ($fallback === 'photobooth')<h3>{{ $package['name'] }}</h3>@endif
                                <div class="sm-pr-price">Rp {{ number_format($package['price'],0,',','.') }} @if ($fallback === 'photobooth')<small>/ acara</small>@endif</div>
                                <ul class="sm-pr-feature-list">@foreach ($package['features'] as $feature)<li><i class="bi bi-check-lg" aria-hidden="true"></i>{{ $feature }}</li>@endforeach</ul>
                                @php $packageUrl = $priceWaLink('Halo SatuMasa, saya tertarik paket ' . $package['name'] . ' ' . $heading . '. Mohon informasi lebih lanjut.'); @endphp
                                <a class="sm-pr-package-button" href="{{ $packageUrl ?? route($fallback) }}" @if($packageUrl) target="_blank" rel="noopener noreferrer" @endif>{{ $packageUrl ? 'Pilih Paket' : ($fallback === 'undangan' ? 'Lihat Template' : 'Lihat Layanan') }} <i class="bi bi-chevron-right"></i></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endforeach
    <section class="sm-pr-consult" aria-labelledby="smPriceConsultTitle">
        <div class="container sm-container"><div class="sm-pr-consult-inner">
            <i class="bi bi-tags sm-pr-consult-icon" aria-hidden="true"></i>
            <div><h2 id="smPriceConsultTitle">Butuh Paket Khusus?</h2><p>Ingin paket yang lebih sesuai dengan kebutuhan, jumlah tamu, atau acara besar? Kami siap membantu membuat penawaran terbaik untukmu.</p></div>
            @php $generalWa = $priceWaLink('Halo SatuMasa, saya ingin konsultasi paket khusus untuk acara saya.'); @endphp
            @if ($generalWa)<a class="sm-pr-consult-button" href="{{ $generalWa }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp"></i> Konsultasi &amp; Dapatkan Penawaran</a>@else<button class="sm-pr-consult-button" disabled title="Nomor WhatsApp belum diatur"><i class="bi bi-whatsapp"></i> Konsultasi &amp; Dapatkan Penawaran</button>@endif
        </div></div>
    </section>
    <section class="sm-pr-addons" aria-labelledby="smAddonsTitle">
        <div class="container sm-container"><div class="sm-pr-heading"><h2 id="smAddonsTitle">Fitur Tambahan (Add-On)</h2><p>Lengkapi paketmu dengan berbagai fitur tambahan berikut.</p></div>
            <div class="sm-pr-addon-grid">@foreach($addons as [$icon,$name,$price])<article><i class="bi bi-{{ $icon }}" aria-hidden="true"></i><h3>{{ $name }}</h3><p>{{ $price }}</p></article>@endforeach</div>
            <p class="sm-pr-disclaimer">*Harga dan fasilitas masih contoh desain, bukan penawaran resmi. Fitur mengikuti paket yang disepakati.</p>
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
