@extends('layouts.app')

@section('description', 'Raffa Thrift — aksesoris pakaian thrift pilihan: topi, tas, kacamata, jam tangan, dan lainnya. Satu barang, satu cerita.')

@section('content')

{{-- ============ HERO ============ --}}
<section class="hero">
    <div class="container position-relative" style="z-index: 1;">
        <div class="row align-items-center g-5">
            <div class="col-lg-8">
                <span class="mono-label d-inline-block mb-3">// Aksesoris thrift · Est. {{ date('Y') }}</span>
                <h1 class="hero-title">
                    <span>RAFFA</span>
                    <span class="outline">THRIFT</span>
                </h1>
                <p class="lead hero-lead mb-4">
                    Aksesoris pakaian bekas berkualitas — topi, tas, kacamata, jam tangan, dan pelengkap outfit lain.
                    Dipilih satu per satu, dicuci, dan siap menemani gayamu.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('products.index') }}" class="btn btn-raffa btn-lg">
                        Lihat Produk <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-ghost btn-lg">Tentang Kami</a>
                </div>
            </div>

            <div class="col-lg-4 d-none d-lg-flex justify-content-center">
                <div class="sticker" aria-hidden="true">
                    <svg viewBox="0 0 200 200" class="sticker-ring">
                        <defs><path id="ring" d="M100,100 m-78,0 a78,78 0 1,1 156,0 a78,78 0 1,1 -156,0"/></defs>
                        <text><textPath href="#ring" startOffset="0">PRELOVED ✦ PILIHAN ✦ SATU BARANG SATU CERITA ✦ </textPath></text>
                    </svg>
                    <div class="sticker-core">@include('partials.logo', ['uid' => 'stk', 'size' => 84])</div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============ PRODUK PILIHAN (5 produk) ============ --}}
<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
            <div>
                <span class="mono-label d-block mb-2">// 01 — Pilihan minggu ini</span>
                <h2 class="section-title mb-0">Baru gantung di rak</h2>
            </div>
            <a href="{{ route('products.index') }}" class="btn btn-ghost">
                Lihat Produk <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-xl-5 tag-row">
            @forelse ($featured as $product)
                <div class="col">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-secondary mb-0">Belum ada produk. Jalankan <code>php artisan migrate --seed</code> untuk mengisi data contoh.</div>
                </div>
            @endforelse
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('products.index') }}" class="btn btn-raffa btn-lg">
                Lihat Semua Produk <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</section>

@foreach ($featured as $product)
    @include('partials.product-modal', ['product' => $product])
@endforeach

{{-- ============ ARTIKEL TERBARU (dikelola admin) ============ --}}
@if (isset($latestArticles) && $latestArticles->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5">
            <div>
                <span class="mono-label d-block mb-2">// 02 — Tips & cerita thrift</span>
                <h2 class="section-title mb-0">Artikel terbaru</h2>
            </div>
            <a href="{{ route('articles.index') }}" class="btn btn-ghost">
                Semua Artikel <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>

        <div class="row g-4">
            @foreach ($latestArticles as $article)
                <div class="col-md-4">
                    @include('partials.article-card', ['article' => $article])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============ KENAPA RAFFA THRIFT ============ --}}
<section class="section section-band">
    <div class="container">
        <div class="row g-4">
            @php
                $points = [
                    ['01', 'Seleksi ketat', 'Hanya barang berkondisi baik yang masuk rak. Cacat kecil kami tulis jujur di deskripsi.'],
                    ['02', 'Sudah dicuci', 'Setiap item dibersihkan dan disanitasi sebelum dijual, jadi langsung siap dipakai.'],
                    ['03', 'Harga bersahabat', 'Gaya berkarakter tidak harus mahal. Harga jelas, tanpa biaya tersembunyi.'],
                ];
            @endphp
            @foreach ($points as [$no, $title, $text])
                <div class="col-md-4">
                    <div class="point">
                        <span class="point-no">{{ $no }}</span>
                        <h3 class="h5">{{ $title }}</h3>
                        <p class="text-muted-2 mb-0">{{ $text }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="section">
    <div class="container">
        <div class="cta-band">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="mono-label d-block mb-2">// Ada yang kamu taksir?</span>
                    <h2 class="mb-2">Barang thrift cuma 1 pcs. Kabari kami sebelum kehabisan.</h2>
                    <p class="mb-0 text-muted-2">Chat via WhatsApp atau ikuti update barang baru di TikTok {{ config('company.tiktok_handle') }}.</p>
                </div>
                <div class="col-lg-5 d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-raffa btn-lg">
                        <i class="bi bi-whatsapp me-1"></i> WhatsApp
                    </a>
                    <a href="{{ config('company.tiktok') }}" target="_blank" rel="noopener" class="btn btn-ghost btn-lg">
                        <i class="bi bi-tiktok me-1"></i> TikTok
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
