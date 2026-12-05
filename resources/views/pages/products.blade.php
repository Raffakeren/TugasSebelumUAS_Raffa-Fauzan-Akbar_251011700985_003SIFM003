@extends('layouts.app')

@section('title', 'Produk')
@section('description', 'Katalog aksesoris thrift Raffa Thrift: topi, tas, kacamata, jam tangan, sabuk, dompet, dan lainnya.')

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Produk</li>
            </ol>
        </nav>
        <h1 class="page-title mb-2">Produk</h1>
        <p class="mb-0 text-muted-2">Klik <strong>Lihat Detail</strong> pada label untuk membuka detail produk.</p>
    </div>
</header>

<section class="section pt-4">
    <div class="container">

        <div class="d-flex justify-content-between align-items-center mono-label mb-4">
            <span>// Halaman {{ $products->currentPage() }} dari {{ $products->lastPage() }}</span>
            <span>{{ $products->total() }} produk</span>
        </div>

        <div class="row g-4 row-cols-2 row-cols-md-3 row-cols-xl-5 tag-row">
            @forelse ($products as $product)
                <div class="col">
                    @include('partials.product-card', ['product' => $product])
                </div>
            @empty
                <div class="col-12">
                    <div class="cta-band text-center">
                        <h2 class="h4">Tidak ada produk di halaman ini</h2>
                        <a href="{{ route('products.index') }}" class="btn btn-raffa mt-2">Kembali ke halaman 1</a>
                    </div>
                </div>
            @endforelse
        </div>

        {{-- Navigasi halaman: 1 -> Berikutnya -> 2 --}}
        @if ($products->lastPage() > 1)
            <nav class="pager" aria-label="Navigasi halaman produk">
                @if ($products->onFirstPage())
                    <span class="pager-btn disabled"><i class="bi bi-arrow-left"></i> Sebelumnya</span>
                @else
                    <a class="pager-btn" href="{{ $products->previousPageUrl() }}" rel="prev"><i class="bi bi-arrow-left"></i> Sebelumnya</a>
                @endif

                <span class="pager-count">
                    @for ($i = 1; $i <= $products->lastPage(); $i++)
                        <a href="{{ $products->url($i) }}" class="{{ $i === $products->currentPage() ? 'on' : '' }}"
                           @if ($i === $products->currentPage()) aria-current="page" @endif>{{ str_pad((string) $i, 2, '0', STR_PAD_LEFT) }}</a>
                    @endfor
                </span>

                @if ($products->hasMorePages())
                    <a class="pager-btn" href="{{ $products->nextPageUrl() }}" rel="next">Berikutnya <i class="bi bi-arrow-right"></i></a>
                @else
                    <span class="pager-btn disabled">Berikutnya <i class="bi bi-arrow-right"></i></span>
                @endif
            </nav>
        @endif
    </div>
</section>

@foreach ($products as $product)
    @include('partials.product-modal', ['product' => $product])
@endforeach

@endsection
