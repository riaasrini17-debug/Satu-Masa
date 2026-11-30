@extends('layouts.app')
@section('title', $template['name'] . ' | SatuMasa')
@section('content')


@php

    $cover = asset('image/undangan/' . $template['image']);

    $wa = preg_replace(
        '/\D+/',
        '',
        (string) config('satumasa.whatsapp_number', '')
    );

    // Mengambil seluruh data template
    $allTemplates = collect(
        $templates ?? config('satumasa_template', [])
    );

    // Rekomendasi template selain yang sedang dibuka
    $related = $allTemplates
        ->filter(function ($item) use ($template) {
            return $item['id'] !== $template['id'];
        })
        ->sortByDesc(function ($item) use ($template) {
            return $item['slug'] === $template['slug'];
        })
        ->values()
        ->take(5);

    $sections = [
        'cover' => 'Cover',
        'profile' => 'Profil Mempelai / Tuan Rumah',
        'schedule' => 'Jadwal Acara',
        'location' => 'Lokasi Acara',
        'gallery' => 'Galeri Foto',
        'guest' => 'Ucapan & Doa'
    ];

    $extras = [
        'gift' => ['credit-card', 'Amplop Digital'],
        'countdown' => ['clock', 'Hitung Mundur'],
        'story' => ['quote', 'Story / Quotes'],
        'card' => ['credit-card-2-front', 'Kartu Rekening'],
        'video' => ['play-btn', 'Video'],
        'note' => ['plus-circle', 'Catatan Tambahan']
    ];

@endphp

<div class="sd-page" id="sdPage" data-wa="{{ $wa }}" data-template="{{ $template['name'] }}">
<div class="container sm-container">
    <nav class="sd-breadcrumb" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><i class="bi bi-chevron-right"></i><a href="{{ route('undangan') }}">Undangan Digital</a><i class="bi bi-chevron-right"></i><span>Detail Template</span></nav>
    <div class="sd-main">
        <div class="sd-visual">
            <button class="sd-arrow sd-prev" type="button" data-step="-1" aria-label="Bagian sebelumnya"><i class="bi bi-chevron-left"></i></button>
            <div class="sd-phone"><div class="sd-notch"></div><button type="button" class="sd-music" data-music aria-label="Putar musik demo"><i class="bi bi-music-note-beamed"></i></button><div class="sd-screen" id="sdScreen" tabindex="0" aria-label="Preview undangan, dapat digulir"></div></div>
            <button class="sd-arrow sd-next" type="button" data-step="1" aria-label="Bagian berikutnya"><i class="bi bi-chevron-right"></i></button>
            <small>Demo interaktif · Gulir layar untuk melihat isi</small>
        </div>
        <div class="sd-info">
            <span class="sd-pill"><i class="bi bi-stars"></i> Undangan Digital</span>
            <h1>{{ $template['name'] }}</h1><div class="sd-price">Rp {{ number_format($template['price'], 0, ',', '.') }}</div><small class="sd-muted">Harga contoh, belum final</small>
            <p>{{ $template['description'] }}</p>
            @foreach([['display','Desain Responsif','Tampilan nyaman di berbagai perangkat.'],['music-note-beamed','Request Lagu','Pilih musik sesuai suasana acaramu.'],['qr-code','QR Check-In Tamu','Opsi pencatatan kehadiran tamu.'],['pencil','Custom Nama & Detail','Atur isi, urutan dan tampilan sendiri.']] as [$icon,$title,$desc])
            <div class="sd-feature"><i class="bi bi-{{ $icon }}"></i><div><strong>{{ $title }}</strong><small>{{ $desc }}</small></div></div>
            @endforeach
        </div>
        <aside class="sd-buy"><button type="button" class="sd-btn sd-primary" data-order @disabled(!$wa)><i class="bi bi-whatsapp"></i> Gunakan Template Ini</button><button type="button" class="sd-btn sd-outline" id="sdFullscreen"><i class="bi bi-play-circle"></i> Lihat Demo Fullscreen</button><button type="button" class="sd-btn sd-outline" data-custom><i class="bi bi-sliders"></i> Custom Template</button><hr><h3>Sudah Termasuk:</h3><ul>@foreach(['Halaman pembuka (cover)','Profil tuan rumah','Detail acara','Lokasi & peta','Buku tamu / ucapan','Galeri foto','Request lagu','QR Check-In (opsional)'] as $feature)<li><i class="bi bi-check-lg"></i>{{ $feature }}</li>@endforeach</ul><small class="sd-muted">Fitur mengikuti paket yang dipilih. @if(!$wa) Nomor WhatsApp belum diatur. @endif</small></aside>
    </div>
    <div class="sd-thumbs" id="sdThumbs" aria-label="Bagian undangan"></div>
    <section class="sd-custom" id="sdCustom">
        <div class="sd-tabs" role="group" aria-label="Informasi template"><button type="button" data-tab="about" class="active"><i class="bi bi-file-text"></i> Tentang Template</button><button type="button" data-tab="custom"><i class="bi bi-sliders"></i> Kustomisasi & Fitur</button><button type="button" data-tab="order"><i class="bi bi-cart"></i> Cara Pemesanan</button></div>
        <div data-panel="about" class="sd-custom-grid"><div><h2>Bisa Disesuaikan Sesuai Keinginanmu</h2><p>Tidak hanya nama dan tanggal. Atur urutan bagian, tambahkan elemen, ubah warna, dan lihat hasilnya langsung.</p><button type="button" class="sd-btn sd-primary" data-custom>Mulai Kustomisasi <i class="bi bi-stars"></i></button></div><div class="sd-soft"><h3>Atur Urutan Halaman</h3><small>Drag & drop atau gunakan tombol panah</small><div class="sd-mini-list"><span>⠿ &nbsp; Jadwal Acara</span><span>⠿ &nbsp; Profil Mempelai</span><span>⠿ &nbsp; Galeri Foto</span><span>⠿ &nbsp; Rekening / Hadiah</span></div></div><div class="sd-soft"><h3>Tambahkan Elemen</h3><div class="sd-extra-grid">@foreach($extras as $key=>[$icon,$label])<button type="button" data-extra="{{ $key }}"><i class="bi bi-{{ $icon }}"></i>{{ $label }}</button>@endforeach</div></div></div>
        <div data-panel="custom" hidden class="sd-editor"><div><h2>Editor Undangan</h2><p>Perubahan langsung terlihat pada preview HP. Data hanya untuk demo, belum disimpan ke server.</p><div class="sd-fields"><label>Nama acara / mempelai<input id="sdNames" value="{{ $template['code'] }}" maxlength="80"></label><label>Tanggal acara<input type="date" id="sdDate"></label><label>Lokasi acara<input id="sdPlace" value="Lokasi acara contoh" maxlength="100"></label><label>Warna aksen<input type="color" id="sdColor" value="#3779ae"></label><label>Musik sendiri (opsional)<input type="file" id="sdAudioFile" accept="audio/*"></label><label>Foto galeri (opsional)<input type="file" id="sdPhotoFile" accept="image/*" multiple></label><label>Nama bank (demo)<input id="sdBank" placeholder="Nama bank"></label><label>Nomor rekening (demo)<input id="sdAccount" placeholder="Gunakan nomor contoh" maxlength="40"></label><label>Video (opsional)<input type="file" id="sdVideoFile" accept="video/*"></label><label>Story / catatan<textarea id="sdStory" rows="2" maxlength="300"></textarea></label></div><button type="button" class="sd-btn sd-outline" id="sdReset">Reset Kustomisasi</button></div><div class="sd-soft"><h3>Urutan bagian</h3><small>Cover tetap di awal. Geser atau pakai panah.</small><div id="sdOrderList"></div></div><div class="sd-soft"><h3>Tambah elemen</h3><div class="sd-extra-grid">@foreach($extras as $key=>[$icon,$label])<button type="button" data-extra="{{ $key }}"><i class="bi bi-{{ $icon }}"></i>{{ $label }}</button>@endforeach</div><button type="button" class="sd-btn sd-primary sd-editor-preview" id="sdBackPreview">Lihat Hasil Preview</button></div></div>
        <div data-panel="order" hidden class="sd-order-panel"><h2>Cara Pemesanan</h2><p>Pilih template, sesuaikan isi, kemudian kirim kebutuhan desain ke tim SatuMasa melalui WhatsApp. Harga dan pembayaran dikonfirmasi bersama tim.</p><button type="button" class="sd-btn sd-primary" data-order @disabled(!$wa)>Konsultasi via WhatsApp</button></div>
    </section>
    
{{-- REKOMENDASI TEMPLATE --}}
<section class="sd-related">

    <h2>Template Lainnya yang Mungkin Kamu Suka</h2>

    <div class="sd-related-grid">

        @forelse ($related as $item)

            <a href="{{ route('undangan.detail', $item['id']) }}"
               class="sd-related-card">

                <img
                    src="{{ asset('image/undangan/' . $item['image']) }}"
                    alt="{{ $item['name'] }}"
                    loading="lazy"
                >

                <div>
                    <strong>{{ $item['name'] }}</strong>

                    <small>
                        Rp {{ number_format($item['price'], 0, ',', '.') }}
                    </small>

                    <i class="bi bi-chevron-right"></i>
                </div>

            </a>

        @empty

            <div class="sd-related-empty">
                <i class="bi bi-grid"></i>
                <p>Rekomendasi template belum tersedia.</p>
            </div>

        @endforelse

    </div>

    <a class="sd-all" href="{{ route('undangan') }}">
        Lihat Semua Template
        <i class="bi bi-arrow-right"></i>
    </a>

</section>

</div>
<audio id="sdAudio" src="{{ asset('audio/satumasa-demo.mp3') }}" loop preload="none"></audio>
<dialog id="sdDialog" class="sd-dialog"><div class="sd-dialog-bar"><button type="button" data-music class="sd-btn sd-outline"><i class="bi bi-music-note-beamed"></i> Musik</button><button type="button" id="sdClose" class="sd-btn sd-outline">Tutup <i class="bi bi-x-lg"></i></button></div><div id="sdFullScreen" class="sd-fullscreen"></div></dialog>
<template id="sdCoverSource"><img src="{{ $cover }}" alt="Contoh desain {{ $template['name'] }}"></template>
<script type="application/json" id="sdData">{!! json_encode(['sections'=>$sections,'extras'=>collect($extras)->map(fn($v)=>$v[1])->all(),'label'=>$template['label'],'style'=>$template['style']], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
</div>
@endsection
@push('styles')
<link rel="stylesheet" href="{{ asset('css/detail-undangan.css') }}">
@endpush
@push('scripts')
<script src="{{ asset('js/detail-undangan.js') }}" defer></script>
@endpush
