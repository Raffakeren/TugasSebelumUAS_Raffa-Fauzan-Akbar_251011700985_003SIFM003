@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan data ' . config('company.name'))

@section('content')

@php
    $stats = [
        ['Artikel', $totalArticles,  'bi-newspaper', 'primary', route('admin.articles.index')],
        ['Produk',  $totalProducts,  'bi-box-seam',  'success', route('admin.products.index')],
        ['Galeri',  $totalGalleries, 'bi-images',    'warning', route('admin.galleries.index')],
        ['Pesan Masuk', $totalMessages, 'bi-envelope', 'danger', null],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($stats as [$label, $total, $icon, $color, $url])
        <div class="col-6 col-xl-3">
            <div class="card stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}"><i class="bi {{ $icon }}"></i></div>
                    <div>
                        <div class="text-secondary small">Total {{ $label }}</div>
                        <div class="fs-3 fw-bold lh-1">{{ $total }}</div>
                    </div>
                </div>
                @if ($url)
                    <a href="{{ $url }}" class="stretched-link" aria-label="Kelola {{ $label }}"></a>
                @endif
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>Produk Terbaru</strong>
                <a href="{{ route('admin.products.index') }}" class="small">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light"><tr><th>Produk</th><th>Kategori</th><th class="text-end">Harga</th></tr></thead>
                    <tbody>
                    @forelse ($latestProducts as $product)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if ($product->image_url)<img src="{{ $product->image_url }}" alt="" class="thumb" style="width:40px;height:40px;">@endif
                                    <span>{{ $product->name }}</span>
                                </div>
                            </td>
                            <td>{{ $product->category_label }}</td>
                            <td class="text-end">{{ $product->price_label }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-secondary py-4">Belum ada produk.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card h-100">
            <div class="card-header bg-white"><strong>Pesan Terbaru dari Website</strong></div>
            <ul class="list-group list-group-flush">
                @forelse ($latestMessages as $msg)
                    <li class="list-group-item">
                        <div class="d-flex justify-content-between gap-2">
                            <strong class="text-truncate">{{ $msg->name }}</strong>
                            <small class="text-secondary text-nowrap">{{ $msg->created_at->diffForHumans() }}</small>
                        </div>
                        <div class="small text-secondary text-truncate">{{ $msg->subject }}</div>
                        <div class="small text-truncate">{{ $msg->message }}</div>
                    </li>
                @empty
                    <li class="list-group-item text-center text-secondary py-4">Belum ada pesan masuk.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-body">
        <h2 class="h6 mb-3">Menu Pengelolaan</h2>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.profile.edit') }}" class="btn btn-outline-dark"><i class="bi bi-building me-1"></i> Profil Perusahaan</a>
            <a href="{{ route('admin.articles.create') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg me-1"></i> Tambah Artikel</a>
            <a href="{{ route('admin.products.create') }}" class="btn btn-outline-success"><i class="bi bi-plus-lg me-1"></i> Tambah Produk</a>
            <a href="{{ route('admin.galleries.create') }}" class="btn btn-outline-warning"><i class="bi bi-plus-lg me-1"></i> Tambah Foto Galeri</a>
            <a href="{{ route('admin.products.pdf') }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export Laporan Produk (PDF)</a>
        </div>
    </div>
</div>

@endsection
