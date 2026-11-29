@extends('layouts.app')

@section('title', 'Undangan Digital | SatuMasa')
@section('description', 'Jelajahi pilihan template undangan digital SatuMasa untuk pernikahan, ulang tahun, wisuda, lamaran, dan acara spesial.')

@section('content')
@php
    // Katalog dan route detail memakai config/satumasa_templates.php.
    $templates = $templates ?? config('satumasa_templates', []);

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
                <span class="sm-catalog-pill"><i class="bi bi-stars" aria-hidden="true"></i> Koleksi Undangan Digital</span>
                <h1 id="smCatalogTitle">Temukan Undangan Digital <span>untuk Momen Spesialmu</span></h1>
                <p>Pilih template undangan yang elegan, praktis, dan bisa disesuaikan dengan tema acaramu. Bagikan momen bahagiamu dengan cara yang lebih modern dan berkesan.</p>
                <div class="sm-catalog-hero-actions">
                    <a class="sm-catalog-button sm-catalog-button-accent" href="#template-undangan">
                        <i class="bi bi-grid" aria-hidden="true"></i> Jelajahi Template <span aria-hidden="true">→</span>
                    </a>
                    <a class="sm-catalog-button sm-catalog-button-outline" href="#konsultasi-undangan">
                        <i class="bi bi-chat-dots" aria-hidden="true"></i> Konsultasi Desain
                    </a>
                </div>
            </div>
            <div class="sm-catalog-hero-visual">
                <img src="{{ asset('image/undangan/hero-koleksi.webp') }}"
                     alt="Contoh undangan floral, ulang tahun, dan wisuda pada smartphone"
                     width="970" height="510" fetchpriority="high">
            </div>
        </div>
    </section>

    {{-- 2. KELEBIHAN CEPAT --}}
    <section class="sm-catalog-benefit-strip" aria-label="Keunggulan undangan SatuMasa">
        <div class="container sm-container">
            <div class="sm-catalog-mini-features">
                <div class="sm-catalog-mini-feature"><span><i class="bi bi-layers"></i></span><div><strong>{{ count($templates) }} Pilihan Template</strong><small>Beragam tema acara</small></div></div>
                <div class="sm-catalog-mini-feature"><span><i class="bi bi-pencil-square"></i></span><div><strong>Bisa Custom Desain</strong><small>Sesuai kebutuhanmu</small></div></div>
                <div class="sm-catalog-mini-feature"><span><i class="bi bi-lightning-charge"></i></span><div><strong>Alur Praktis</strong><small>Mudah memilih dan konsultasi</small></div></div>
                <div class="sm-catalog-mini-feature"><span><i class="bi bi-share"></i></span><div><strong>Mudah Dibagikan</strong><small>Melalui link undangan</small></div></div>
            </div>
        </div>
    </section>

    {{-- 3. PENCARIAN DAN KATALOG --}}
    <section class="sm-catalog-section" id="template-undangan" aria-labelledby="smTemplateHeading">
        <div class="container sm-container">
            <div class="sm-catalog-toolbar">
                <label class="sm-catalog-search" for="smSearchTemplate">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <input type="search" id="smSearchTemplate" placeholder="Cari nama template undangan..." autocomplete="off" aria-label="Cari nama template undangan">
                </label>
            </div>

            <div class="sm-catalog-filters" role="group" aria-label="Filter kategori undangan">
                <button type="button" class="sm-filter-btn active" data-category="semua" aria-pressed="true">Semua</button>
                <button type="button" class="sm-filter-btn" data-category="pernikahan" aria-pressed="false">Pernikahan</button>
                <button type="button" class="sm-filter-btn" data-category="ulang-tahun" aria-pressed="false">Ulang Tahun</button>
                <button type="button" class="sm-filter-btn" data-category="wisuda" aria-pressed="false">Wisuda</button>
                <button type="button" class="sm-filter-btn" data-category="lamaran" aria-pressed="false">Lamaran</button>
                <button type="button" class="sm-filter-btn" data-category="sekolah" aria-pressed="false">Sekolah</button>
                <button type="button" class="sm-filter-btn" data-category="corporate" aria-pressed="false">Corporate</button>
            </div>

            <div class="sm-catalog-result">
                <h2 id="smTemplateHeading">Jelajahi Template</h2>
                <span id="smTemplateCount" role="status" aria-live="polite">{{ count($templates) }} template ditemukan</span>
            </div>

            <div class="sm-catalog-grid" id="smCatalogGrid">
                @foreach($templates as $template)
                    <div class="sm-catalog-item"
                         data-category="{{ $template['slug'] }}"
                         data-name="{{ mb_strtolower($template['name']) }}"
                         data-price="{{ $template['price'] }}">
                        <article class="sm-catalog-card">
                            <div class="sm-catalog-cover">
                                <img src="{{ asset('image/undangan/' . $template['image']) }}"
                                     alt="Desain {{ $template['name'] }} untuk {{ $template['category'] }}"
                                     width="480" height="300" loading="lazy">
                            </div>
                            <div class="sm-catalog-card-body">
                                <span class="sm-catalog-category">{{ $template['category'] }}</span>
                                <h3>{{ $template['name'] }}</h3>
                                <div class="sm-catalog-price">Rp {{ number_format($template['price'], 0, ',', '.') }}</div>
                                <div class="sm-catalog-actions">
                                    <button type="button" class="sm-catalog-preview-btn"
                                            data-bs-toggle="modal" data-bs-target="#smTemplatePreview"
                                            data-template="{{ $template['name'] }}"
                                            data-image="{{ asset('image/undangan/' . $template['image']) }}"
                                            data-label="{{ $template['label'] }}"
                                            data-code="{{ $template['code'] }}"
                                            data-style="{{ $template['style'] }}"
                                            data-detail-url="{{ route('undangan.detail', $template['id']) }}">
                                        Preview
                                    </button>
                                    <a href="{{ route('undangan.detail', $template['id']) }}" class="sm-catalog-order-btn">Pilih</a>
                                </div>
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
            <p class="sm-catalog-demo-note">Koleksi dan harga saat ini merupakan contoh tampilan pengembangan SatuMasa.</p>
        </div>
    </section>

    {{-- 4. KEUNGGULAN UNDANGAN DIGITAL --}}
    <section class="sm-catalog-value" aria-labelledby="smValueHeading">
        <div class="container sm-container">
            <div class="sm-catalog-heading">
                <span class="sm-catalog-pill">Keunggulan Undangan Digital</span>
                <h2 id="smValueHeading">Kenapa Pilih Undangan Digital <em>di SatuMasa?</em></h2>
            </div>
            <div class="sm-catalog-values-grid">
                <div class="sm-catalog-value-item"><span><i class="bi bi-gem"></i></span><div><h3>Desain Elegan &amp; Modern</h3><p>Tampilan menarik dan beragam tema.</p></div></div>
                <div class="sm-catalog-value-item"><span><i class="bi bi-share"></i></span><div><h3>Mudah Dibagikan</h3><p>Cukup dengan link undangan.</p></div></div>
                <div class="sm-catalog-value-item"><span><i class="bi bi-calendar-event"></i></span><div><h3>Informasi Lengkap</h3><p>Detail acara dan lokasi tersedia.</p></div></div>
                <div class="sm-catalog-value-item"><span><i class="bi bi-sliders"></i></span><div><h3>Bisa Custom Tema</h3><p>Sesuaikan desain dengan acaramu.</p></div></div>
            </div>
        </div>
    </section>

    {{-- 5. CARA PEMESANAN --}}
    <section class="sm-catalog-how" id="cara-pesan" aria-labelledby="smHowHeading">
        <div class="container sm-container">
            <div class="sm-catalog-heading">
                <span class="sm-catalog-pill">Cara Pemesanan</span>
                <h2 id="smHowHeading">Dapatkan Undanganmu dalam <em>3 Langkah Mudah</em></h2>
            </div>
            <div class="sm-catalog-how-grid">
                <div class="sm-how-card"><span class="sm-how-icon"><i class="bi bi-cursor"></i><small>1</small></span><div><h3>Pilih Template</h3><p>Jelajahi dan tentukan desain favoritmu.</p></div></div>
                <div class="sm-how-card"><span class="sm-how-icon"><i class="bi bi-pencil-square"></i><small>2</small></span><div><h3>Kirim Detail Acara</h3><p>Isi informasi acara dan permintaan desain.</p></div></div>
                <div class="sm-how-card"><span class="sm-how-icon"><i class="bi bi-check-circle"></i><small>3</small></span><div><h3>Undangan Siap Dibagikan</h3><p>Setelah selesai dibuat, bagikan ke tamu undangan.</p></div></div>
            </div>
        </div>
    </section>

    {{-- 6. KONSULTASI DI BAWAH, SATU TOMBOL SAJA --}}
    <section class="sm-catalog-consult-wrap" aria-labelledby="smConsultHeading">
        <div class="container sm-container">
            <div class="sm-catalog-consult" id="konsultasi-undangan">
                <img src="{{ asset('image/undangan/banner-undangan.webp') }}" width="700" height="406"
                     alt="Inspirasi undangan digital untuk konsultasi desain" loading="lazy">
                <div class="sm-catalog-consult-copy">
                    <h2 id="smConsultHeading">Belum Menemukan Desain yang Cocok?</h2>
                    <p>Konsultasikan kebutuhan undangan digitalmu bersama tim SatuMasa. Kami siap membantu membahas desain sesuai keinginanmu.</p>
                    @if($waLink)
                        <a class="sm-catalog-button sm-catalog-button-navy" href="{{ $waLink }}" target="_blank" rel="noopener noreferrer">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Konsultasi Sekarang
                        </a>
                    @else
                        <span class="sm-catalog-button sm-catalog-button-navy sm-catalog-button-disabled" aria-disabled="true" title="Nomor WhatsApp resmi belum diatur">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> Konsultasi Sekarang
                        </span>
                        <small class="sm-catalog-wa-note">Nomor WhatsApp resmi belum diatur.</small>
                    @endif
                </div>
            </div>
        </div>
    </section>

</div>

{{-- MODAL PREVIEW tetap kompatibel dengan tombol dan JS --}}
<div class="modal fade" id="smTemplatePreview" tabindex="-1" aria-labelledby="smPreviewTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content sm-preview-modal">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="smPreviewTitle">Preview Template</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <div class="sm-modal-cover" id="smModalCover">
                    <img id="smModalImage" src="{{ asset('image/undangan/floral-romance.webp') }}" alt="Preview Floral Romance" width="480" height="300">
                </div>
                <p class="sm-preview-note">Ini contoh ilustrasi desain. Preview undangan interaktif akan dibuat pada tahap berikutnya.</p>
                <a href="{{ route('undangan.detail', 'floral-romance') }}" id="smModalDetail" class="sm-catalog-button sm-catalog-button-navy">Lihat Detail Template <span aria-hidden="true">→</span></a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/undangan.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/undangan.js') }}" defer></script>
@endpush
