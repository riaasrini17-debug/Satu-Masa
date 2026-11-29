<footer class="sm-footer" id="footer">
    <div class="container sm-container">
        <div class="sm-footer-bar">
            <a href="{{ route('home') }}" class="sm-footer-brand" aria-label="Beranda SatuMasa">
                <img src="{{ asset('image/logosm.png') }}" alt="SatuMasa" class="sm-footer-logo" width="148" height="52">
            </a>
            <div class="sm-footer-links">
                <h2>Navigasi</h2>
                <nav aria-label="Navigasi footer">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('undangan') }}">Undangan Digital</a>
                    <a href="{{ route('photobooth') }}">Photobooth</a>
                    <a href="{{ route('harga') }}">Harga &amp; Paket</a>
                </nav>
            </div>
            <div class="sm-footer-socials">
                <h2>Ikuti Kami</h2>
                @php
                    $smSocials = [
                        ['name' => 'Instagram', 'url' => config('satumasa.instagram_url'), 'icon' => 'bi-instagram'],
                        ['name' => 'TikTok', 'url' => config('satumasa.tiktok_url'), 'icon' => 'bi-tiktok'],
                        ['name' => 'YouTube', 'url' => config('satumasa.youtube_url'), 'icon' => 'bi-youtube'],
                    ];
                @endphp
                <div class="sm-footer-social-row">
                    @foreach ($smSocials as $social)
                        @if ($social['url'] && filter_var($social['url'], FILTER_VALIDATE_URL))
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $social['name'] }} SatuMasa"><i class="bi {{ $social['icon'] }}" aria-hidden="true"></i></a>
                        @else
                            <span title="Akun {{ $social['name'] }} belum ditambahkan" aria-label="{{ $social['name'] }} segera hadir"><i class="bi {{ $social['icon'] }}" aria-hidden="true"></i></span>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="sm-footer-bottom">
            <span>© {{ date('Y') }} SatuMasa. All Rights Reserved.</span>
            <span>Rayakan Momen, Bersama SatuMasa.</span>
        </div>
    </div>
</footer>
