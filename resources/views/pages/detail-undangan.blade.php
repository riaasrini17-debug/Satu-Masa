
@extends('layouts.app')

@section('title', $template['name'] . ' | SatuMasa')

@section('content')

<section class="sm-detail-breadcrumb">
    <div class="container sm-container">
        <nav aria-label="Breadcrumb">
            <a href="{{ route('home') }}">Home</a>
            <span>/</span>
            <a href="{{ route('undangan') }}">Undangan Digital</a>
            <span>/</span>
            <strong>{{ $template['name'] }}</strong>
        </nav>
    </div>
</section>

<section class="sm-detail-section">
    <div class="container sm-container">
        <div class="row g-5 align-items-start">

            {{-- PREVIEW --}}
            <div class="col-lg-6">
                <div class="sm-detail-visual">

                    <div class="sm-detail-cover sm-cover-{{ $template['style'] }}">
                        <div class="sm-detail-cover-inner">
                            <span>{{ $template['label'] }}</span>
                            <div class="sm-detail-ornament">✦</div>
                            <h2>{{ $template['code'] }}</h2>
                            <div class="sm-detail-line"></div>
                            <p>
                                SatuMasa Digital Invitation
                            </p>
                        </div>
                    </div>

                    <div class="sm-detail-preview-note">
                        Ilustrasi desain template
                    </div>
                </div>
            </div>

            {{-- INFORMASI TEMPLATE --}}
            <div class="col-lg-6">
                <div class="sm-detail-info">

                    <span class="sm-section-label">
                        {{ strtoupper($template['category']) }}
                    </span>

                    <h1>{{ $template['name'] }}</h1>

                    <p class="sm-detail-description">
                        {{ $template['description'] }}
                    </p>

                    <div class="sm-detail-price-box">
                        <small>Harga Template</small>
                        <strong>
                            Rp {{ number_format($template['price'], 0, ',', '.') }}
                        </strong>
                        <span>* Harga contoh, belum final</span>
                    </div>

                    <h3>Fitur Undangan</h3>

                    <div class="sm-detail-features">
                        <div><span>✓</span> Informasi lengkap acara</div>
                        <div><span>✓</span> Galeri foto</div>
                        <div><span>✓</span> Musik latar pilihan</div>
                        <div><span>✓</span> RSVP dan ucapan tamu</div>
                        <div><span>✓</span> Peta lokasi acara</div>
                        <div><span>✓</span> Mudah dibagikan</div>
                    </div>

                    <div class="sm-detail-actions">
                        <a href="#sm-preview-info"
                           class="sm-btn sm-btn-outline">
                            Lihat Detail Preview
                        </a>

                        <a href="#cara-pesan"
                           class="sm-btn sm-btn-primary">
                            Pesan Template
                            <span>→</span>
                        </a>
                    </div>

                    <p class="sm-detail-helper">
                        Pemesanan melalui WhatsApp akan diaktifkan
                        setelah nomor resmi SatuMasa ditambahkan.
                    </p>

                </div>
            </div>
        </div>
    </div>
</section>

{{-- PREVIEW INFO --}}
<section class="sm-detail-preview-section" id="sm-preview-info">
    <div class="container sm-container">

        <div class="sm-heading text-center">
            <span class="sm-section-label">PREVIEW UNDANGAN</span>
            <h2>Lihat Konsep Desainnya</h2>
            <p>
                Gambaran awal bagaimana undangan digital
                akan terlihat ketika dibuka oleh tamu.
            </p>
        </div>

        <div class="sm-detail-preview-layout">
            <div class="sm-detail-phone">

                <div class="sm-detail-phone-screen sm-cover-{{ $template['style'] }}">
                    <span>YOU ARE INVITED</span>
                    <div class="sm-phone-symbol">✧</div>
                    <h3>{{ $template['code'] }}</h3>
                    <p>{{ $template['label'] }}</p>
                    <small>SatuMasa</small>
                </div>

            </div>

            <div class="sm-detail-preview-copy">
                <span class="sm-section-label">RESPONSIVE DESIGN</span>

                <h2>Indah di Setiap Perangkat</h2>

                <p>
                    Template undangan dirancang agar nyaman
                    dibuka melalui smartphone. Tampilan ini
                    masih berupa contoh visual dan akan
                    dikembangkan menjadi undangan interaktif.
                </p>

                <div class="sm-detail-preview-points">
                    <p>✓ Tampilan mobile-friendly</p>
                    <p>✓ Desain yang bisa dipersonalisasi</p>
                    <p>✓ Informasi acara tersusun rapi</p>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- CARA PESAN --}}
<section class="sm-detail-order" id="cara-pesan">
    <div class="container sm-container">
        <div class="sm-detail-order-box text-center">

            <span class="sm-section-label">PESAN UNDANGAN</span>

            <h2>Sudah Cocok dengan Desain Ini?</h2>

            <p>
                Pilih template favoritmu dan siapkan informasi
                acara. Tim SatuMasa akan membantu proses
                pembuatan undangan digital.
            </p>

            <div class="sm-detail-selected">
                <span>Template pilihan</span>
                <strong>{{ $template['name'] }}</strong>
            </div>

            <a href="{{ route('undangan') }}"
               class="sm-btn sm-btn-primary">
                Lihat Template Lain
            </a>

        </div>
    </div>
</section>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/detail-undangan.css') }}">
@endpush
