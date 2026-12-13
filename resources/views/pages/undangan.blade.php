@extends('layouts.app')

@section('title', 'Undangan Digital | SatuMasa')
@section('description', 'Jelajahi pilihan template undangan digital SatuMasa untuk pernikahan, ulang tahun, wisuda, lamaran, dan acara spesial.')

@section('content')
@php
    // Katalog dan route detail memakai config/satumasa_templates.php.
    $templates = $templates ?? [];

    // Nomor WhatsApp tidak ditebak. Isi SATUMASA_WHATSAPP_NUMBER di .env jika sudah tersedia.
    $waNumber = preg_replace('/\D+/', '', (string) config('satumasa.whatsapp_number', ''));
    $waLink = $waNumber
        ? 'https://wa.me/' . $waNumber . '?text=' . rawurlencode('Halo SatuMasa, saya ingin konsultasi desain undangan digital.')
        : null;
@endphp

<div class="sm-catalog-page">

    {{-- 1. HERO DENGAN MOCKUP UNDANGAN --}}
    <section class="sm-catalog-hero" aria-labelledby="smCatalogTitle">
        <div class="container sm-container sm-catalog-hero-grid">
            <div class="sm-catalog-hero-copy">
                <nav class="sm-catalog-breadcrumb" aria-label="Breadcrumb"><a href="{{ url('/') }}">Home</a> <i class="bi bi-chevron-right"></i> Undangan Digital</nav>
                <span class="sm-catalog-pill">UNDANGAN DIGITAL</span>
                <h1 id="smCatalogTitle">Undangan Digital<br>Elegan, Praktis, dan<br>Sesuai Gayamu <span>♡</span></h1>
                <p>Buat <strong>undangan online</strong> untuk berbagai acara seperti pernikahan, ulang tahun, wisuda, lamaran, hingga acara perusahaan. Desain modern, fitur lengkap, dan bisa dibagikan dengan mudah.</p>
                <div class="sm-catalog-hero-actions">
                    <a class="sm-catalog-button sm-catalog-button-accent" href="#template-undangan">
                        Lihat Template <i class="bi bi-chevron-right"></i>
                    </a>
                    <a class="sm-catalog-button sm-catalog-button-outline" href="{{ $waLink ?? '#konsultasi-undangan' }}">
                        <i class="bi bi-whatsapp" aria-hidden="true"></i> Konsultasi Gratis
                    </a>
                </div>
            </div>
            <div class="sm-catalog-hero-visual">
                <img src="{{ asset('image/undangan/hero-blue.webp') }}"
                     alt="Contoh undangan floral biru dan detail acara"
                     width="970" height="510" fetchpriority="high">
            </div>
        </div>
    </section>

    <section class="sm-catalog-benefit-strip" aria-labelledby="smValueHeading">
        <div class="container sm-container">
            <div class="sm-catalog-heading"><h2 id="smValueHeading">Fitur Unggulan Undangan Digital</h2><p>Lengkap dan interaktif untuk membuat momen spesialmu lebih berkesan.</p></div>
            <div class="sm-catalog-mini-features">
                @foreach ([['palette','Desain Elegan & Kekinian'],['music-note-beamed','Request Lagu'],['qr-code','QR Check-In Tamu'],['sliders','Status Acara'],['printer','Cetak Undangan'],['pencil','Custom Desain']] as [$icon,$label])
                    <div class="sm-catalog-mini-feature"><i class="bi bi-{{ $icon }}" aria-hidden="true"></i><strong>{{ $label }}</strong></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. PENCARIAN DAN KATALOG --}}
    <section class="sm-catalog-section" id="template-undangan" aria-labelledby="smTemplateHeading">
        <div class="container sm-container">
            <div class="sm-catalog-heading"><h2 id="smTemplateHeading">Pilih Template Undangan</h2><p>Temukan berbagai pilihan template sesuai tema acaramu.</p></div>
            <div class="sm-catalog-toolbar">
                <div class="sm-catalog-filters" role="group" aria-label="Filter kategori undangan">
                    @foreach ([
                        'semua' => 'Semua',
                        'pernikahan' => 'Pernikahan',
                        'ulang-tahun' => 'Ulang Tahun',
                        'wisuda' => 'Wisuda',
                        'sekolah' => 'Acara Sekolah',
                        'corporate' => 'Corporate',
                        'lamaran' => 'Lamaran',
                        'lainnya' => 'Lainnya'
                    ] as $key => $label)
                        <button type="button" class="sm-filter-btn {{ $key === 'semua' ? 'active' : '' }}" data-category="{{ $key }}" aria-pressed="{{ $key === 'semua' ? 'true' : 'false' }}">{{ $label }}</button>
                    @endforeach
                </div>
                <label class="sm-catalog-search" for="smSearchTemplate"><i class="bi bi-search"></i><input type="search" id="smSearchTemplate" placeholder="Cari template..." autocomplete="off"></label>
                <select id="smCatalogSort" aria-label="Urutkan template"><option value="default">Urutkan: Default</option><option value="low">Harga terendah</option><option value="high">Harga tertinggi</option><option value="name">Nama A–Z</option></select>
            </div>
            <span id="smTemplateCount" class="sm-catalog-count" role="status" aria-live="polite">{{ count($templates) }} template ditemukan</span>
            <div class="sm-catalog-grid" id="smCatalogGrid">
                @foreach($templates as $template)
                    <div class="sm-catalog-item"
                         data-category="{{ $template['slug'] }}"
                         data-name="{{ mb_strtolower($template['name']) }}"
                         data-price="{{ $template['price'] }}">
                        <article class="sm-catalog-card">
                            <a class="sm-catalog-cover" href="{{ route('undangan.detail', $template['id']) }}">
                                <img src="{{ $template['image_url'] }}"
                                     alt="Desain {{ $template['name'] }} untuk {{ $template['category'] }}"
                                     width="480" height="300" loading="lazy">
                            </a>
                            <div class="sm-catalog-card-body">
                                <div><h3>{{ $template['name'] }}</h3><div class="sm-catalog-price">Rp {{ number_format($template['price'], 0, ',', '.') }}</div></div>
                                <a href="{{ route('undangan.detail', $template['id']) }}" class="sm-catalog-detail" aria-label="Lihat detail {{ $template['name'] }}"><i class="bi bi-chevron-right"></i></a>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>

            <div class="sm-catalog-empty d-none" id="smCatalogEmpty">
                <i class="bi bi-search" aria-hidden="true"></i>
                <h3>Template tidak ditemukan</h3>
                <p>Coba cari nama atau pilih kategori lain.</p>
                <button type="button" id="smResetSearch" class="sm-catalog-button sm-catalog-button-outline">Lihat Semua Template</button>
            </div>
            <button type="button" id="smShowAll" class="sm-catalog-button sm-catalog-button-outline">Lihat Semua Template <i class="bi bi-chevron-right"></i></button>
            <p class="sm-catalog-demo-note">Koleksi dan harga saat ini merupakan contoh tampilan pengembangan SatuMasa.</p>
        </div>
    </section>

    {{-- 5. CARA PEMESANAN --}}
    <section class="sm-catalog-how" id="cara-pesan" aria-labelledby="smHowHeading">
        <div class="container sm-container">
            <div class="sm-catalog-heading">
                <h2 id="smHowHeading">Cara Pesan Undangan Digital</h2><p>Proses pemesanan yang mudah, cepat, dan praktis.</p>
            </div>
            <div class="sm-catalog-how-grid">
                @foreach ([['cursor','Pilih Template','Tentukan desain yang kamu suka.'],['card-list','Isi Detail Acara','Lengkapi data acara, seperti nama, tanggal, lokasi, dll.'],['credit-card','Lakukan Pembayaran','Selesaikan pembayaran sesuai paket yang dipilih.'],['send','Undangan Siap Dibagikan','Undangan digitalmu akan dibuat dan siap dibagikan ke tamu.']] as $i=>[$icon,$title,$desc])
                    <div class="sm-how-card"><span class="sm-how-icon"><small>{{ $i+1 }}</small><i class="bi bi-{{ $icon }}"></i></span><h3>{{ $title }}</h3><p>{{ $desc }}</p></div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- 6. KONSULTASI DI BAWAH, SATU TOMBOL SAJA --}}
    <section class="sm-catalog-consult-wrap" aria-labelledby="smConsultHeading">
        <div class="container sm-container">
            <div class="sm-catalog-consult" id="konsultasi-undangan">
                <i class="bi bi-envelope-paper-heart sm-consult-icon" aria-hidden="true"></i>
                <div class="sm-catalog-consult-copy"><h2 id="smConsultHeading">Siap Membuat Undangan Digitalmu?</h2><p>Pilih template, sesuaikan dengan kebutuhanmu, dan rayakan momen spesial dengan cara yang lebih modern!</p></div>
                <div class="sm-consult-action">
                    @if($waLink)
                        <a class="sm-catalog-button sm-catalog-button-navy" href="{{ $waLink }}" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Konsultasi Gratis Sekarang
                        </a>
                    @else
                        <span class="sm-catalog-button sm-catalog-button-navy sm-catalog-button-disabled" aria-disabled="true" title="Nomor WhatsApp resmi belum diatur">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Konsultasi Gratis Sekarang
                        </span>
                        <small class="sm-catalog-wa-note">Nomor WhatsApp resmi belum diatur.</small>
                    @endif
                </div>
            </div>
        </div>
    </section>

</div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/undangan.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/undangan.js') }}" defer></script>
@endpush
