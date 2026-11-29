@extends('layouts.app')

@section('title', 'SatuMasa | Undangan Digital & Photobooth')
@section('description', 'Undangan digital dan photobooth untuk momen istimewa bersama SatuMasa.')

@section('content')
{{-- HERO: dua layanan utama --}}
<section class="sm-home-hero" aria-labelledby="smHeroTitle">
    <div class="container sm-container">
        <div class="sm-home-hero-layout">
            <div class="sm-home-hero-copy">
                <span class="sm-home-eyebrow"><span aria-hidden="true">✦</span> Undangan Digital &amp; Photobooth</span>
                <h1 id="smHeroTitle">
                    Rayakan Setiap<br>Momen Istimewa
                    <em>Bersama SatuMasa.</em>
                </h1>
                <p>Wujudkan acaramu dengan undangan digital yang elegan dan pengalaman photobooth yang seru, praktis, dan berkesan.</p>
                <div class="sm-home-hero-actions">
                    <a class="sm-home-btn sm-home-btn-peach" href="{{ route('undangan') }}">
                        <i class="bi bi-grid" aria-hidden="true"></i> Lihat Undangan Digital
                        <span aria-hidden="true">→</span>
                    </a>
                    <a class="sm-home-btn sm-home-btn-outline" href="{{ route('photobooth') }}">
                        <i class="bi bi-camera" aria-hidden="true"></i> Lihat Photobooth
                        <span aria-hidden="true">→</span>
                    </a>
                </div>
            </div>
            <div class="sm-home-hero-art">
                <img src="{{ asset('image/hero-visual.png') }}"
                     alt="Contoh undangan digital di HP, kamera, dan strip foto photobooth SatuMasa"
                     width="529" height="290" fetchpriority="high">
            </div>
        </div>
    </div>
</section>

{{-- DUA LAYANAN UNGGULAN --}}
<section class="sm-home-services" id="layanan" aria-labelledby="smServicesTitle">
    <div class="container sm-container">
        <div class="sm-home-heading">
            <span class="sm-home-pill">Layanan Unggulan</span>
            <h2 id="smServicesTitle">Dua Solusi untuk <em>Momen Spesialmu</em></h2>
            <p>Pilih layanan sesuai kebutuhan acaramu dan dapatkan pengalaman yang lebih personal.</p>
        </div>
        <div class="sm-home-service-grid">
            <article class="sm-home-service sm-home-service--invitation" id="undangan">
                <div class="sm-home-service-content">
                    <div class="sm-home-service-icon"><i class="bi bi-envelope" aria-hidden="true"></i></div>
                    <h3>Undangan Digital</h3>
                    <p>Buat undangan online yang elegan, interaktif, dan sesuai dengan tema acaramu.</p>
                    <ul>
                        <li>Beragam template siap pakai</li>
                        <li>Informasi acara lengkap</li>
                        <li>Countdown &amp; galeri*</li>
                        <li>Akses di berbagai perangkat</li>
                    </ul>
                    <a href="{{ route('undangan') }}" class="sm-home-service-cta">Jelajahi Undangan <span aria-hidden="true">→</span></a>
                </div>
                <img class="sm-home-service-art" src="{{ asset('image/undangan-visual.png') }}"
                     alt="Desain undangan digital floral di smartphone"
                     width="196" height="234" loading="lazy">
            </article>
            <article class="sm-home-service sm-home-service--photobooth" id="photobooth">
                <div class="sm-home-service-content">
                    <div class="sm-home-service-icon"><i class="bi bi-camera" aria-hidden="true"></i></div>
                    <h3>Photobooth</h3>
                    <p>Abadikan keseruan acaramu dengan pengalaman photobooth yang seru dan berkualitas.</p>
                    <ul>
                        <li>Pilihan Stand, Studio &amp; Keliling</li>
                        <li>Hasil foto berkualitas</li>
                        <li>Opsi cetak foto langsung</li>
                        <li>Cocok untuk berbagai acara</li>
                    </ul>
                    <a href="{{ route('photobooth') }}" class="sm-home-service-cta">Jelajahi Photobooth <span aria-hidden="true">→</span></a>
                </div>
                <img class="sm-home-service-art" src="{{ asset('image/photobooth-visual.png') }}"
                     alt="Photobooth bertirai warna peach dan strip foto"
                     width="209" height="237" loading="lazy">
            </article>
        </div>
    </div>
</section>

{{-- KENAPA SATUMASA --}}
<section class="sm-home-why" aria-labelledby="smWhyTitle">
    <div class="container sm-container">
        <div class="sm-home-heading sm-home-heading--tight">
            <span class="sm-home-pill">✦ Kenapa SatuMasa?</span>
            <h2 class="sm-visually-hidden" id="smWhyTitle">Kenapa memilih SatuMasa</h2>
        </div>
        <div class="sm-home-why-grid">
            <div class="sm-home-why-item">
                <span class="sm-home-why-icon"><i class="bi bi-gem" aria-hidden="true"></i></span>
                <h3>Pilihan Lengkap</h3>
                <p>Template undangan dan jenis photobooth yang beragam.</p>
            </div>
            <div class="sm-home-why-item">
                <span class="sm-home-why-icon"><i class="bi bi-stars" aria-hidden="true"></i></span>
                <h3>Fleksibel &amp; Personal</h3>
                <p>Bisa disesuaikan dengan tema dan kebutuhan acaramu.</p>
            </div>
            <div class="sm-home-why-item">
                <span class="sm-home-why-icon"><i class="bi bi-lightning-charge" aria-hidden="true"></i></span>
                <h3>Praktis &amp; Cepat</h3>
                <p>Alur pemilihan dan konsultasi dibuat lebih mudah.</p>
            </div>
            <div class="sm-home-why-item">
                <span class="sm-home-why-icon"><i class="bi bi-heart" aria-hidden="true"></i></span>
                <h3>Hasil Berkesan</h3>
                <p>Lengkapi acara spesialmu dengan momen yang tak terlupakan.</p>
            </div>
        </div>
    </div>
</section>

{{-- TIGA LANGKAH --}}
<section class="sm-home-steps" aria-labelledby="smStepsTitle">
    <div class="container sm-container">
        <div class="sm-home-heading sm-home-heading--tight">
            <span class="sm-home-pill">Cara Memesan</span>
            <h2 id="smStepsTitle">Wujudkan Acaramu dalam <em>3 Langkah</em></h2>
        </div>
        <div class="sm-home-step-grid">
            <div class="sm-home-step">
                <span class="sm-home-step-icon"><i class="bi bi-hand-index" aria-hidden="true"></i><small>1</small></span>
                <div><h3>Pilih Layanan</h3><p>Tentukan undangan digital atau photobooth sesuai kebutuhan.</p></div>
            </div>
            <div class="sm-home-step">
                <span class="sm-home-step-icon"><i class="bi bi-calendar-event" aria-hidden="true"></i><small>2</small></span>
                <div><h3>Konsultasi &amp; Atur Detail</h3><p>Diskusikan konsep, tanggal, dan kebutuhan acaramu.</p></div>
            </div>
            <div class="sm-home-step">
                <span class="sm-home-step-icon"><i class="bi bi-check-circle" aria-hidden="true"></i><small>3</small></span>
                <div><h3>Konfirmasi &amp; Rayakan</h3><p>Lanjutkan pemesanan dan siapkan momen spesialmu.</p></div>
            </div>
        </div>
    </div>
</section>

{{-- INSPIRASI: enam ilustrasi dari referensi --}}
<section class="sm-home-inspiration" aria-labelledby="smInspirationTitle">
    <div class="container sm-container">
        <div class="sm-home-heading sm-home-heading--tight">
            <h2 id="smInspirationTitle">Inspirasi Undangan &amp; Photobooth</h2>
        </div>
        @php
            $inspirations = [
                ['image' => 'gallery-pernikahan.webp', 'name' => 'Undangan Pernikahan', 'route' => 'undangan'],
                ['image' => 'gallery-ulang-tahun.webp', 'name' => 'Undangan Ulang Tahun', 'route' => 'undangan'],
                ['image' => 'gallery-wisuda.webp', 'name' => 'Undangan Wisuda', 'route' => 'undangan'],
                ['image' => 'gallery-photostrip.webp', 'name' => 'Foto Photobooth', 'route' => 'photobooth'],
                ['image' => 'gallery-booth-floral.webp', 'name' => 'Photobooth Floral', 'route' => 'photobooth'],
                ['image' => 'gallery-booth-ungu.webp', 'name' => 'Photobooth Purple', 'route' => 'photobooth'],
            ];
        @endphp
        <div class="sm-home-gallery">
            @foreach ($inspirations as $item)
                <a href="{{ route($item['route']) }}" class="sm-home-gallery-card" aria-label="Lihat {{ $item['name'] }}">
                    <img src="{{ asset('image/' . $item['image']) }}" alt="{{ $item['name'] }} SatuMasa" width="160" height="120" loading="lazy">
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- FAQ --}}
<section class="sm-home-faq" id="sm-home-faq" aria-labelledby="smFaqTitle">
    <div class="container sm-container">
        <div class="sm-home-faq-wrap">
            <div class="sm-home-faq-intro">
                <span class="sm-home-faq-bubbles" aria-hidden="true"><b>?</b><b>?</b></span>
                <div><h2 id="smFaqTitle">Pertanyaan<br>yang Sering Ditanyakan</h2>
                <p>Temukan jawaban untuk pertanyaan seputar pemesanan dan layanan SatuMasa.</p></div>
            </div>
            <div class="accordion sm-home-accordion" id="smHomeFAQ">
                <div class="accordion-item">
                    <h3 class="accordion-header" id="smFaqHead1">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#smFaq1" aria-expanded="false" aria-controls="smFaq1">Bagaimana cara memesan di SatuMasa?</button>
                    </h3>
                    <div id="smFaq1" class="accordion-collapse collapse" data-bs-parent="#smHomeFAQ" aria-labelledby="smFaqHead1">
                        <div class="accordion-body">Pilih layanan yang kamu inginkan, diskusikan kebutuhan acara, kemudian konfirmasi paket dan detail pemesanan bersama tim SatuMasa.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="smFaqHead2">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#smFaq2" aria-expanded="false" aria-controls="smFaq2">Apakah desain undangan bisa disesuaikan?</button>
                    </h3>
                    <div id="smFaq2" class="accordion-collapse collapse" data-bs-parent="#smHomeFAQ" aria-labelledby="smFaqHead2">
                        <div class="accordion-body">Bisa, mengikuti opsi personalisasi yang tersedia pada template dan paket yang dipilih.</div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h3 class="accordion-header" id="smFaqHead3">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#smFaq3" aria-expanded="false" aria-controls="smFaq3">Apa saja pilihan layanan photobooth yang tersedia?</button>
                    </h3>
                    <div id="smFaq3" class="accordion-collapse collapse" data-bs-parent="#smHomeFAQ" aria-labelledby="smFaqHead3">
                        <div class="accordion-body">SatuMasa menyiapkan konsep Photobooth Stand, Studio, dan Keliling. Pilihan dan fasilitasnya dapat dilihat pada halaman Photobooth.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BANNER WHATSAPP --}}
<section class="sm-home-contact-banner" aria-labelledby="smHomeContactTitle">
    <div class="container sm-container">
        <div class="sm-home-contact-inner">
            <img class="sm-home-contact-art" src="{{ asset('image/banner-visual.png') }}" alt="Ilustrasi smartphone undangan dengan dekorasi bunga" width="233" height="152" loading="lazy">
            <div class="sm-home-contact-copy">
                <h2 id="smHomeContactTitle">Siap Rayakan <em>Momen Spesialmu?</em></h2>
                <p>Hubungi tim SatuMasa sekarang dan dapatkan rekomendasi layanan sesuai kebutuhan acaramu.</p>
            </div>
            @php
                $smWhatsapp = preg_replace('/\D+/', '', (string) config('satumasa.whatsapp_number', ''));
                $smWhatsappUrl = $smWhatsapp ? 'https://wa.me/' . $smWhatsapp . '?text=' . rawurlencode('Halo SatuMasa, saya ingin konsultasi tentang layanan untuk acara saya.') : null;
            @endphp
            @if ($smWhatsappUrl)
                <a href="{{ $smWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="sm-home-whatsapp"><i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi WhatsApp <span aria-hidden="true">→</span></a>
            @else
                <span class="sm-home-whatsapp sm-home-whatsapp--disabled" title="Masukkan nomor WhatsApp resmi di .env terlebih dahulu"><i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi WhatsApp <span aria-hidden="true">→</span></span>
            @endif
        </div>
    </div>
</section>

<p class="sm-visually-hidden">*Fitur galeri dan countdown pada undangan bergantung pada template atau paket dan masih dalam tahap pengembangan.</p>
@endsection
