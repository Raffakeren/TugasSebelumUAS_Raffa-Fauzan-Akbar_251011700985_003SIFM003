@extends('layouts.app')

@section('title', 'Tentang Kami')
@section('description', 'Kenali Raffa Thrift: toko aksesoris pakaian thrift dengan seleksi ketat, harga jujur, dan satu cerita di setiap barang.')

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Tentang Kami</li>
            </ol>
        </nav>
        <h1 class="page-title mb-2">Tentang Kami</h1>
        <p class="mb-0 text-muted-2">Mengenal {{ config('company.name') }} dan cara kami memilih setiap barang.</p>
    </div>
</header>

{{-- Profil --}}
<section class="section pt-4">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <span class="mono-label d-block mb-2">// Siapa kami</span>
                <h2 class="section-title mb-3">Toko aksesoris thrift dengan cerita di tiap label</h2>
                @if ($profile && filled($profile->description))
                    @foreach (preg_split('/\R{2,}/', trim($profile->description)) as $paragraph)
                        <p class="text-muted-2 {{ $loop->last ? 'mb-0' : '' }}">{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                @else
                    <p class="text-muted-2">
                        {{ config('company.name') }} adalah toko yang bergerak di bidang aksesoris pakaian thrift: topi, tas, sabuk, kacamata, jam tangan, dompet, syal, dan perhiasan.
                        Semua barang kami pilih sendiri, kami cek kondisinya, lalu kami bersihkan sebelum dipajang.
                    </p>
                    <p class="text-muted-2 mb-0">
                        Thrift berarti memberi barang bagus kesempatan kedua. Kamu mendapat gaya yang tidak pasaran dengan harga terjangkau,
                        dan barang tetap beredar alih-alih menumpuk di lemari.
                    </p>
                @endif
            </div>
            <div class="col-lg-6">
                <div class="hang-tag about-tag">
                    <div class="tag-body">
                        <div class="tag-meta"><span>NO. 000</span><span>Raffa Thrift</span></div>
                        <div class="about-tag-art">@include('partials.logo', ['uid' => 'abt', 'size' => 120])</div>
                        <h3 class="tag-name mb-1">Satu barang, satu cerita.</h3>
                        <p class="tag-summary mb-0">Stok thrift hanya 1 pcs per item. Kalau suka, jangan menunggu terlalu lama.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Visi & nilai --}}
<section class="section section-band">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <span class="mono-label d-block mb-2">// Visi</span>
                <h2 class="section-title">{{ $profile && filled($profile->vision) ? $profile->vision : 'Membuat gaya berkarakter terjangkau untuk semua orang.' }}</h2>

                @if ($profile && count($profile->mission_list))
                    <span class="mono-label d-block mt-4 mb-2">// Misi</span>
                    <ul class="list-unstyled d-grid gap-2 mb-0">
                        @foreach ($profile->mission_list as $point)
                            <li class="d-flex gap-2 text-muted-2"><i class="bi bi-check2-square"></i><span>{{ $point }}</span></li>
                        @endforeach
                    </ul>
                @endif
            </div>
            <div class="col-lg-7">
                <div class="row g-4">
                    @php
                        $values = [
                            ['bi-search', 'Seleksi ketat', 'Kami hanya menjual barang yang kami sendiri mau pakai.'],
                            ['bi-droplet', 'Bersih & higienis', 'Setiap item dicuci dan disanitasi sebelum dijual.'],
                            ['bi-chat-square-text', 'Jujur', 'Kondisi dan cacat kecil ditulis apa adanya, lengkap dengan grade.'],
                            ['bi-recycle', 'Ramah lingkungan', 'Memperpanjang umur barang berarti mengurangi limbah fashion.'],
                        ];
                    @endphp
                    @foreach ($values as [$icon, $title, $text])
                        <div class="col-sm-6">
                            <div class="point h-100">
                                <i class="bi {{ $icon }} point-icon"></i>
                                <h3 class="h6">{{ $title }}</h3>
                                <p class="text-muted-2 small mb-0">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Cara belanja --}}
<section class="section">
    <div class="container">
        <span class="mono-label d-block mb-2">// Cara belanja</span>
        <h2 class="section-title mb-4">Tiga langkah, tanpa ribet</h2>
        <div class="row g-4">
            @php
                $steps = [
                    ['Pilih produk', 'Lihat katalog dan buka detail produk yang kamu suka.'],
                    ['Tanya stok via WhatsApp', 'Klik tombol WhatsApp di detail produk, pesan otomatis sudah terisi.'],
                    ['Bayar & terima', 'Setelah sepakat, kami kemas dan kirim, atau ambil langsung di toko.'],
                ];
            @endphp
            @foreach ($steps as $i => [$title, $text])
                <div class="col-md-4">
                    <div class="d-flex gap-3">
                        <span class="step-num flex-shrink-0">{{ $i + 1 }}</span>
                        <div>
                            <h3 class="h6 mb-1">{{ $title }}</h3>
                            <p class="text-muted-2 small mb-0">{{ $text }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Lokasi --}}
<section class="section pt-0">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5">
                <div class="cta-band h-100">
                    <span class="mono-label d-block mb-2">// Lokasi</span>
                    <h2 class="h3 mb-3">Mampir ke toko</h2>
                    <ul class="list-unstyled d-grid gap-3 mb-4">
                        <li class="d-flex gap-3"><i class="bi bi-geo-alt"></i><span>{{ config('company.address') }}</span></li>
                        <li class="d-flex gap-3"><i class="bi bi-clock"></i><span>{{ config('company.hours') }}</span></li>
                        <li class="d-flex gap-3"><i class="bi bi-whatsapp"></i><span>{{ config('company.whatsapp_display') }}</span></li>
                        <li class="d-flex gap-3"><i class="bi bi-tiktok"></i><span>{{ config('company.tiktok_handle') }}</span></li>
                    </ul>
                    <a href="{{ config('company.maps_url') }}" target="_blank" rel="noopener" class="btn btn-raffa">
                        <i class="bi bi-map me-1"></i> Buka di Google Maps
                    </a>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="map-frame">
                    <iframe src="{{ config('company.maps_embed') }}" title="Lokasi Raffa Thrift" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
