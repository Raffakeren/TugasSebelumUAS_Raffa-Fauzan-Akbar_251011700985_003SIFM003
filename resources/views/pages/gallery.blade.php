@extends('layouts.app')

@section('title', 'Galeri')
@section('description', 'Galeri foto toko dan katalog ' . config('company.name') . '.')

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Galeri</li>
            </ol>
        </nav>
        <h1 class="page-title mb-2">Galeri</h1>
        <p class="mb-0 text-muted-2">Intip suasana toko dan koleksi {{ config('company.name') }}. Klik foto untuk memperbesar.</p>
    </div>
</header>

<section class="section pt-4">
    <div class="container">
        <div class="row g-3 row-cols-2 row-cols-md-3 row-cols-xl-4">
            @forelse ($galleries as $gallery)
                <div class="col">
                    <figure class="point p-0 m-0 h-100">
                        <button type="button" class="p-0 border-0 bg-transparent w-100 d-block"
                                data-bs-toggle="modal" data-bs-target="#foto-{{ $gallery->id }}" aria-label="Perbesar {{ $gallery->title }}">
                            <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" loading="lazy"
                                 style="width:100%;aspect-ratio:1/1;object-fit:cover;display:block;">
                        </button>
                        <figcaption class="p-3">
                            <strong class="d-block small">{{ $gallery->title }}</strong>
                            @if ($gallery->description)
                                <span class="text-muted-2 small">{{ \Illuminate\Support\Str::limit($gallery->description, 70) }}</span>
                            @endif
                        </figcaption>
                    </figure>
                </div>
            @empty
                <div class="col-12">
                    <div class="cta-band text-center">
                        <h2 class="h4 mb-0">Belum ada foto di galeri.</h2>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($galleries->hasPages())
            <div class="d-flex justify-content-center mt-5">{{ $galleries->links() }}</div>
        @endif
    </div>
</section>

@foreach ($galleries as $gallery)
    <div class="modal fade" id="foto-{{ $gallery->id }}" tabindex="-1" aria-label="{{ $gallery->title }}" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <button type="button" class="btn-close modal-x" data-bs-dismiss="modal" aria-label="Tutup"></button>
                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="img-fluid w-100">
                <div class="p-3">
                    <strong>{{ $gallery->title }}</strong>
                    @if ($gallery->description)<p class="text-muted-2 small mb-0 mt-1">{{ $gallery->description }}</p>@endif
                </div>
            </div>
        </div>
    </div>
@endforeach

@endsection
