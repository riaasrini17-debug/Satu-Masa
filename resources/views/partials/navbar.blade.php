<nav class="navbar navbar-expand-lg sm-navbar sticky-top" aria-label="Navigasi utama SatuMasa">
    <div class="container sm-container">
        <a class="navbar-brand sm-navbar-brand" href="{{ route('home') }}" aria-label="SatuMasa - Beranda">
            <img src="{{ asset('image/logosm.png') }}" alt="SatuMasa" class="sm-logo" width="148" height="52">
        </a>
        <button class="navbar-toggler sm-navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#smNavbar"
                aria-controls="smNavbar" aria-expanded="false" aria-label="Buka menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="smNavbar">
            <ul class="navbar-nav mx-auto align-items-lg-center sm-nav-list">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('undangan', 'undangan.detail') ? 'active' : '' }}" href="{{ route('undangan') }}">Undangan Digital</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('photobooth') ? 'active' : '' }}" href="{{ route('photobooth') }}">Photobooth</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('harga') ? 'active' : '' }}" href="{{ route('harga') }}">Harga &amp; Paket</a></li>
                {{-- Menu Kontak sengaja tidak ditampilkan sesuai desain terbaru. --}}
            </ul>
            @php
                $smNavWhatsapp = preg_replace('/\D+/', '', (string) config('satumasa.whatsapp_number', ''));
                $smNavWhatsappUrl = $smNavWhatsapp ? 'https://wa.me/' . $smNavWhatsapp . '?text=' . rawurlencode('Halo SatuMasa, saya ingin konsultasi layanan.') : null;
            @endphp
            @if ($smNavWhatsappUrl)
                <a href="{{ $smNavWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="sm-nav-whatsapp"><i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi WhatsApp</a>
            @else
                <span class="sm-nav-whatsapp sm-home-whatsapp--disabled" title="Nomor WhatsApp resmi belum diatur"><i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi WhatsApp</span>
            @endif
        </div>
    </div>
</nav>
