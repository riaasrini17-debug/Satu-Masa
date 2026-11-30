@extends('layouts.app')
@section('title', 'Photobooth | SatuMasa')
@section('description', 'Layanan photobooth Stand, Studio dan Keliling dari SatuMasa.')
@section('content')
@php
    $wa = preg_replace('/\D+/', '', (string) config('satumasa.whatsapp_number', ''));
    $waLink = fn($message) => $wa ? 'https://wa.me/'.$wa.'?text='.rawurlencode($message) : null;
    $features = [
        ['lightning-charge','Hasil Instan','Foto langsung jadi dalam hitungan detik.'],
        ['printer','Print di Tempat','Cetak foto sesuai paket.'],
        ['images','Unggah ke Galeri','Akses hasil foto melalui link atau QR.'],
        ['pencil','Custom Template','Sesuaikan frame, warna, logo dan teks.'],
        ['emoji-smile','Atribut & Properti','Properti seru sesuai tema acara.'],
        ['people','Operator Profesional','Pendampingan selama acara.'],
    ];
    $frames = [
        ['floral','Pernikahan','Floral Wedding'], ['graduation','Wisuda','Graduation'],
        ['birthday','Ulang Tahun','Birthday Party'], ['corporate','Corporate','Company Gathering'],
        ['friends','Lainnya','Best Friends'],
    ];
    // Harga dan fasilitas contoh dari desain, bukan tarif resmi.
    $packages = [
        ['Stand Frame',750000,'stand-blue',['Setup photobooth standar','Backdrop & frame','Foto digital (QR download)','Operator selama acara']],
        ['Studio',1250000,'studio-blue',['Pencahayaan studio','Background custom','Foto digital & cetak (hingga 200 lembar)','Operator & perlengkapan']],
        ['Keliling',1750000,'keliling-blue',['Photobooth mobile','Kamera + iPad + live print','Cetak foto (hingga 300 lembar)','Galeri foto digital']],
    ];
    $steps = [
        ['whatsapp','Konsultasi & Pilih Paket','Hubungi kami dan pilih paket yang sesuai.'],
        ['calendar-event','Tentukan Detail Acara','Informasikan tanggal, lokasi dan tema acara.'],
        ['check-circle','Konfirmasi & Pembayaran','Konfirmasi pemesanan dan pembayaran.'],
        ['camera','Nikmati Acara','Tim menyiapkan photobooth di lokasi acara.'],
    ];
@endphp
<div class="sm-pb-page" id="pbPage" data-wa="{{ $wa }}">
    <section class="sm-pb-hero">
        <div class="container sm-container sm-pb-hero-grid">
            <div class="sm-pb-hero-copy">
                <span class="sm-pb-eyebrow"><i class="bi bi-camera"></i> Photobooth</span>
                <h1>Abadikan Momen Spesial dengan Photobooth <span>♡</span></h1>
                <p>Hadirkan keseruan di acara pernikahan, ulang tahun, wisuda, gathering, dan berbagai acara lainnya dengan layanan photobooth yang modern, interaktif, dan bisa disesuaikan dengan tema acaramu.</p>
                <div class="sm-pb-hero-actions">
                    <a class="sm-pb-button sm-pb-button-navy" href="#paket-photobooth">Lihat Paket <i class="bi bi-chevron-right"></i></a>
                    <a class="sm-pb-button sm-pb-button-outline" href="{{ $waLink('Halo SatuMasa, saya ingin konsultasi photobooth.') ?? '#konsultasi-photobooth' }}"><i class="bi bi-whatsapp"></i> Konsultasi Gratis</a>
                </div>
            </div>
            <img class="sm-pb-hero-art" src="{{ asset('image/photobooth/hero-blue.webp') }}" alt="Photobooth dengan tirai biru dan contoh strip foto" fetchpriority="high">
        </div>
    </section>
    <section class="sm-pb-section" aria-labelledby="pbFeatures">
        <div class="container sm-container">
            <div class="sm-pb-section-head"><h2 id="pbFeatures">Fitur Unggulan Photobooth</h2><p>Nikmati berbagai fitur interaktif untuk membuat acara kamu semakin berkesan.</p></div>
            <div class="pb-features">
                @foreach($features as [$icon,$title,$desc])
                    <article><i class="bi bi-{{ $icon }}"></i><h3>{{ $title }}</h3><p>{{ $desc }}</p></article>
                @endforeach
            </div>
        </div>
    </section>
    <section class="sm-pb-section" id="template-photobooth">
        <div class="container sm-container">
            <div class="sm-pb-section-head"><h2>Template Photobooth</h2><p>Pilih desain favoritmu atau buat desain sendiri sesuai tema acara.</p></div>
            <div class="pb-filters" role="group" aria-label="Kategori template">
                @foreach(['Semua','Pernikahan','Ulang Tahun','Wisuda','Acara Sekolah','Corporate','Lainnya'] as $cat)
                    <button type="button" data-filter="{{ $cat }}" class="{{ $loop->first ? 'active' : '' }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $cat }}</button>
                @endforeach
            </div>
            <div class="pb-template-layout">
                <div class="pb-frames" id="pbFrames">
                    @foreach($frames as [$key,$cat,$title])
                        <button type="button" class="pb-frame" data-category="{{ $cat }}" data-frame="{{ $key }}" data-title="{{ $title }}">
                            <img src="{{ asset('image/photobooth/frame-'.$key.'.webp') }}" alt="{{ $title }}" loading="lazy"><span>{{ $title }}</span>
                        </button>
                    @endforeach
                    <p id="pbEmpty" hidden>Belum ada template kategori ini. Kamu bisa membuat desain custom.</p>
                </div>
                <aside class="pb-custom-call"><h3>Buat Template Sesuai Keinginanmu!</h3><p>Atur warna, layout foto, teks, logo dan dekorasi sesuai tema acaramu.</p><button type="button" class="sm-pb-button sm-pb-button-outline" id="pbCustom"><i class="bi bi-pencil"></i> Custom Template Sekarang</button></aside>
            </div>
        </div>
    </section>
    <section class="sm-pb-section" id="paket-photobooth">
        <div class="container sm-container">
            <div class="sm-pb-section-head"><h2>Pilihan Paket Photobooth</h2><p>Pilih paket sesuai kebutuhan dan skala acaramu.</p></div>
            <div class="sm-pb-package-grid">
                @foreach($packages as [$name,$price,$image,$items])
                    <article class="sm-pb-package-card {{ $loop->index === 1 ? 'popular' : '' }}">
                        @if($loop->index === 1)<span class="pb-popular">Paket Rekomendasi</span>@endif
                        <img src="{{ asset('image/photobooth/'.$image.'.webp') }}" alt="{{ $name }}" loading="lazy">
                        <div class="sm-pb-package-body"><h3>{{ $name }}</h3><strong>Rp {{ number_format($price,0,',','.') }} <small>/ acara</small></strong><ul>@foreach($items as $item)<li><i class="bi bi-check-lg"></i> {{ $item }}</li>@endforeach</ul>
                            <a class="sm-pb-button {{ $loop->index === 1 ? 'sm-pb-button-navy' : 'sm-pb-button-outline' }}" href="{{ $waLink('Halo SatuMasa, saya tertarik paket Photobooth '.$name) ?? '#konsultasi-photobooth' }}">Pilih Paket <i class="bi bi-chevron-right"></i></a>
                        </div>
                    </article>
                @endforeach
            </div>
            <p class="pb-note">Harga dan fasilitas merupakan contoh desain, belum menjadi penawaran resmi.</p>
        </div>
    </section>
    <section class="sm-pb-section"><div class="container sm-container"><div class="sm-pb-section-head"><h2>Cara Pesan Photobooth</h2><p>Proses pemesanan yang mudah, cepat, dan praktis.</p></div><div class="pb-steps">@foreach($steps as [$icon,$title,$desc])<article><b>{{ $loop->iteration }}</b><i class="bi bi-{{ $icon }}"></i><h3>{{ $title }}</h3><p>{{ $desc }}</p></article>@endforeach</div></div></section>
    <section class="sm-pb-section" id="konsultasi-photobooth"><div class="container sm-container"><div class="pb-cta"><i class="bi bi-camera"></i><div><h2>Wujudkan Photobooth Impianmu Sekarang!</h2><p>Pilih paket, tentukan template, atau custom desain sesuai tema acaramu.</p></div>@if($wa)<a class="sm-pb-button sm-pb-button-navy" href="{{ $waLink('Halo SatuMasa, saya ingin konsultasi photobooth.') }}"><i class="bi bi-whatsapp"></i> Hubungi Kami Sekarang</a>@else<button disabled class="sm-pb-button sm-pb-button-navy">WhatsApp belum diatur</button>@endif</div></div></section>
    <dialog id="pbEditor" class="pb-editor"><div class="pb-editor-head"><h2>Custom Template Photobooth</h2><button type="button" id="pbClose" aria-label="Tutup"><i class="bi bi-x-lg"></i></button></div><div class="pb-editor-grid"><div><label>Judul acara<input id="pbText" value="Momen Spesial" maxlength="60"></label><label>Warna frame<input type="color" id="pbColor" value="#d9eaff"></label><label>Layout foto<select id="pbLayout"><option value="3">3 foto vertikal</option><option value="2">2 foto vertikal</option><option value="4">4 foto (grid)</option></select></label><fieldset class="pb-photo-fields">
    <legend>Foto contoh</legend>
    @for ($i = 1; $i <= 4; $i++)
        <div class="pb-photo-slot" data-photo-slot @if($i > 3) hidden @endif>
            <label for="pbPhoto{{ $i }}">Foto {{ $i }}</label>
            <input type="file" id="pbPhoto{{ $i }}" accept="image/*">
            <div class="pb-photo-actions">
                <small data-status aria-live="polite">Belum ada foto</small>
                <button type="button" data-remove disabled><i class="bi bi-trash"></i> Hapus</button>
            </div>
        </div>
    @endfor
</fieldset>
<div class="pb-photo-slot">
    <label for="pbLogo">Logo (opsional)</label>
    <input type="file" id="pbLogo" accept="image/*">
    <div class="pb-photo-actions">
        <small id="pbLogoStatus" aria-live="polite">Belum ada logo</small>
        <button type="button" id="pbRemoveLogo" disabled><i class="bi bi-trash"></i> Hapus logo</button>
    </div>
</div>
<button type="button" id="pbResetPhotos" class="sm-pb-button sm-pb-button-outline">Hapus semua foto &amp; logo</button><label>Dekorasi<select id="pbDecor"><option value="">Minimal</option><option value="♡">Hati</option><option value="✦">Bintang</option><option value="❀">Bunga</option></select></label><p class="pb-note">Preview lokal. Foto tidak diunggah ke server.</p><button class="sm-pb-button sm-pb-button-navy" type="button" id="pbSave">Simpan PNG</button></div><div class="pb-preview"><canvas id="pbCanvas" width="600" height="1000" aria-label="Preview frame custom"></canvas><img id="pbOriginal" hidden alt="Referensi template pilihan"></div></div></dialog>
</div>
@endsection
@push('styles')
<link rel="stylesheet" href="{{ asset('css/photobooth.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('js/photobooth.js') }}" defer></script>
@endpush
