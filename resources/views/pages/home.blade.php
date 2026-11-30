@extends('layouts.app')

@section('title', 'SatuMasa | Undangan Digital & Photobooth')
@section('description', 'Undangan digital dan photobooth untuk momen istimewa bersama SatuMasa.')

@section('content')
@php
    $smWhatsapp = preg_replace('/\D+/', '', (string) config('satumasa.whatsapp_number', ''));
    $smWhatsappUrl = $smWhatsapp ? 'https://wa.me/' . $smWhatsapp . '?text=' . rawurlencode('Halo SatuMasa, saya ingin konsultasi tentang layanan untuk acara saya.') : null;
    $smHargaUrl = \Illuminate\Support\Facades\Route::has('harga') ? route('harga') : ($smWhatsappUrl ?: '#sm-home-contact');
@endphp
<section class="sm-home-hero">
    <div class="container sm-container sm-home-hero-layout">
        <div class="sm-home-hero-copy">
            <span class="sm-home-eyebrow">Undangan Digital &amp; Photobooth</span>
            <h1>Rayakan Momen<br>Spesialmu dengan<br>Cara Modern <span class="sm-heart" aria-hidden="true">♡</span></h1>
            <p>Buat <strong>undangan digital</strong> yang elegan dan hadirkan photobooth seru di acara spesialmu, semua dalam satu layanan yang praktis dan profesional.</p>
            <div class="sm-home-hero-actions">
                <a class="sm-home-btn sm-home-btn-primary" href="{{ $smHargaUrl }}">Lihat Paket &amp; Harga <i class="bi bi-chevron-right"></i></a>
                <a class="sm-home-btn sm-home-btn-outline" href="{{ $smWhatsappUrl ?: '#sm-home-contact' }}" @if($smWhatsappUrl) target="_blank" rel="noopener noreferrer" @endif><i class="bi bi-whatsapp"></i> Hubungi Kami</a>
            </div>
        </div>
        <div class="sm-home-hero-art"><img src="{{ asset('image/home/hero.webp') }}" alt="Undangan digital dan strip foto photobooth" fetchpriority="high"></div>
    </div>
</section>
<section class="sm-home-services" id="layanan"><div class="container sm-container">
    <div class="sm-home-heading"><span class="sm-home-pill">Layanan Kami</span><h2>Solusi Lengkap untuk Acara Spesialmu</h2><p>Dua layanan utama untuk membuat momen pentingmu lebih berkesan,<br> modern, dan tak terlupakan.</p></div>
    <div class="sm-home-service-grid">
        @foreach ([
            ['Undangan Digital','invitation.webp','envelope','Undangan modern, elegan, dan interaktif yang bisa dibagikan dengan mudah.',['Desain elegan & kekinian','RSVP, peta lokasi, dan galeri','Bisa custom sesuai tema acara'],'undangan'],
            ['Photobooth','photobooth.webp','camera','Hadirkan keseruan di acaramu dengan photobooth yang stylish dan interaktif.',['Berbagai pilihan backdrop & template','Hasil foto instan (cetak & digital)','Cocok untuk berbagai acara'],'photobooth']
        ] as $service)
        <article class="sm-home-service">
            <img class="sm-home-service-art" src="{{ asset('image/home/'.$service[1]) }}" alt="{{ $service[0] }}" loading="lazy">
            <div class="sm-home-service-content"><i class="bi bi-{{ $service[2] }} sm-home-service-icon" aria-hidden="true"></i><h3>{{ $service[0] }}</h3><p>{{ $service[3] }}</p><ul>@foreach($service[4] as $feature)<li>{{ $feature }}</li>@endforeach</ul><a href="{{ route($service[5]) }}" class="sm-home-btn sm-home-btn-primary sm-home-btn-small">Lihat Detail <i class="bi bi-chevron-right"></i></a></div>
        </article>
        @endforeach
    </div>
</div></section>
<section class="sm-home-templates" id="template"><div class="container sm-container">
    <div class="sm-home-heading"><h2 class="sm-home-lined">Pilihan Template</h2><p>Berbagai pilihan desain undangan digital dan template photobooth<br> yang bisa disesuaikan dengan tema acaramu.</p></div>
    <div class="sm-home-tabs" role="group" aria-label="Jenis template">
        <button type="button" class="sm-home-btn sm-home-btn-primary" data-sm-tab="invitation" aria-pressed="true"><i class="bi bi-envelope"></i> Template Undangan Digital</button>
        <button type="button" class="sm-home-btn sm-home-btn-outline" data-sm-tab="photo" aria-pressed="false"><i class="bi bi-camera"></i> Template Photobooth</button>
    </div>
    <div class="sm-home-carousel">
        <button type="button" class="sm-home-arrow sm-home-prev" aria-label="Template sebelumnya"><i class="bi bi-chevron-left"></i></button>
        <div class="sm-home-track" id="smHomeTrack"></div>
        <button type="button" class="sm-home-arrow sm-home-next" aria-label="Template berikutnya"><i class="bi bi-chevron-right"></i></button>
    </div>
    <div class="sm-home-dots" id="smHomeDots"></div>
</div></section>
<section class="sm-home-steps"><div class="container sm-container"><div class="sm-home-steps-panel">
    <div class="sm-home-heading"><h2 class="sm-home-lined">Gimana Cara Pesennya?</h2><p>Proses pemesanan yang mudah, cepat, dan praktis.</p></div>
    <div class="sm-home-step-grid">
    @foreach ([['clipboard','Pilih Layanan','Tentukan layanan, tema, dan paket yang kamu mau.'],['pencil-square','Isi Data & Konfirmasi','Kirimkan detail acara dan lakukan pembayaran.'],['check-circle','Selesai!','Undangan digital siap dibagikan atau photobooth siap untuk acaramu.']] as $step)
        <article class="sm-home-step"><span class="sm-home-step-number">{{ $loop->iteration }}</span><i class="bi bi-{{ $step[0] }}" aria-hidden="true"></i><h3>{{ $step[1] }}</h3><p>{{ $step[2] }}</p></article>
    @endforeach
    </div>
</div></div></section>
<section class="sm-home-faq" id="sm-home-faq"><div class="container sm-container sm-home-faq-wrap">
    <div class="sm-home-faq-intro"><span class="sm-home-eyebrow">FAQ</span><h2>Pertanyaan yang<br>Sering Diajukan</h2></div>
    <div class="sm-home-faq-list">
    @foreach ([['Berapa lama proses pembuatan undangan digital?','Waktu pengerjaan bergantung pada template, kelengkapan data, dan kebutuhan revisi. Hubungi kami untuk estimasi.'],['Apakah desain bisa custom sesuai tema?','Bisa, sesuai opsi personalisasi pada template dan paket yang dipilih.'],['Untuk photobooth, apakah sudah termasuk crew dan alat?','Fasilitas alat dan operator mengikuti paket yang dipilih.'],['Bagaimana cara pembayaran?','Informasi pembayaran diberikan setelah paket dan detail pesanan dikonfirmasi.'],['Apakah bisa revisi setelah jadi?','Ketentuan revisi mengikuti paket dan kesepakatan pemesanan.']] as $faq)
        <details><summary>{{ $faq[0] }}<i class="bi bi-chevron-down" aria-hidden="true"></i></summary><p>{{ $faq[1] }}</p></details>
    @endforeach
    </div>
</div></section>
<section class="sm-home-contact-banner" id="sm-home-contact"><div class="container sm-container"><div class="sm-home-contact-inner">
    <i class="bi bi-calendar-event sm-home-contact-icon" aria-hidden="true"></i><div class="sm-home-contact-copy"><h2>Siap Rayakan Momen Spesialmu?</h2><p>Yuk, wujudkan undangan digital impianmu dan hadirkan photobooth seru di acaramu!</p></div>
    @if($smWhatsappUrl)<a class="sm-home-whatsapp" href="{{ $smWhatsappUrl }}" target="_blank" rel="noopener noreferrer"><i class="bi bi-whatsapp"></i> Hubungi Kami Sekarang</a>@else<span class="sm-home-whatsapp sm-home-whatsapp--disabled" title="Nomor WhatsApp belum dikonfigurasi"><i class="bi bi-whatsapp"></i> Hubungi Kami Sekarang</span>@endif
</div></div></section>
<script>
(() => {
    const track = document.getElementById('smHomeTrack');
    const dots = document.getElementById('smHomeDots');
    if (!track || !dots) return;
    const base = @json(asset('image/home'));
    const urls = { invitation: @json(route('undangan')), photo: @json(route('photobooth')) };
    const data = {
        invitation: [['Elegant Floral','elegant-floral'],['Green Nature','green-nature'],['Blush Sakura','blush-sakura'],['Midnight Blue','midnight-blue'],['Blue Garden','blue-garden']],
        photo: [['Floral','frame-floral'],['Graduation','frame-graduation'],['Birthday','frame-birthday'],['Corporate','frame-corporate'],['Best Friends','frame-friends']]
    };
    let active = 'invitation', offset = 0;
    function render() {
        track.replaceChildren();
        data[active].forEach((_, index) => {
            const [name,file] = data[active][(index+offset)%data[active].length];
            const a=document.createElement('a'); a.href=urls[active]; a.className='sm-home-template-card'; a.setAttribute('aria-label','Lihat template '+name); a.title=name;
            const img=document.createElement('img'); img.src=base+'/'+file+'.webp'; img.alt=name; img.loading='lazy'; a.append(img); track.append(a);
        });
        dots.replaceChildren();
        data[active].forEach((_,index)=>{const btn=document.createElement('button');btn.type='button';btn.className=index===offset?'active':'';btn.setAttribute('aria-label','Tampilkan urutan '+(index+1));btn.setAttribute('aria-pressed',String(index===offset));btn.onclick=()=>{offset=index;render();};dots.append(btn);});
        track.scrollLeft=0;
    }
    document.querySelectorAll('[data-sm-tab]').forEach(btn=>btn.addEventListener('click',()=>{
        active=btn.dataset.smTab; offset=0;
        document.querySelectorAll('[data-sm-tab]').forEach(b=>{const selected=b===btn;b.classList.toggle('sm-home-btn-primary',selected);b.classList.toggle('sm-home-btn-outline',!selected);b.setAttribute('aria-pressed',String(selected));});render();
    }));
    function move(n){offset=(offset+n+data[active].length)%data[active].length;render();}
    document.querySelector('.sm-home-prev').addEventListener('click',()=>move(-1));
    document.querySelector('.sm-home-next').addEventListener('click',()=>move(1));
    render();
})();
</script>
@endsection
