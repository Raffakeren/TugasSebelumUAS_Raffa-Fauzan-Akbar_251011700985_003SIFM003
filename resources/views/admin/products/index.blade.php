@extends('layouts.admin')

@section('title', 'Produk')
@section('subtitle', 'Kelola katalog produk thrift.')

@section('actions')
    <div class="d-flex flex-wrap gap-2">
        <div class="btn-group">
            <a href="{{ route('admin.products.pdf', request()->only('category')) }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
            <button type="button" class="btn btn-danger dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false"><span class="visually-hidden">Opsi export</span></button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="{{ route('admin.products.pdf', array_merge(request()->only('category'), ['preview' => 1])) }}" target="_blank" rel="noopener"><i class="bi bi-eye me-1"></i> Pratinjau di browser</a></li>
            </ul>
        </div>
        <a href="{{ route('admin.products.create') }}" class="btn btn-dark"><i class="bi bi-plus-lg me-1"></i> Tambah Produk</a>
    </div>
@endsection

@section('content')

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('admin.products.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama produk...">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select" aria-label="Filter kategori">
                    <option value="">Semua kategori</option>
                    @foreach (\App\Models\Product::CATEGORIES as $key => $label)
                        <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-dark" type="submit"><i class="bi bi-funnel"></i> Filter</button>
                @if (request()->filled('q') || request()->filled('category'))<a href="{{ route('admin.products.index') }}" class="btn btn-link">Reset</a>@endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:70px">Foto</th><th>Produk</th><th>Kategori</th><th>Ukuran</th><th>Grade</th>
                    <th class="text-end">Harga</th><th class="text-end" style="width:130px">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="" class="thumb">
                        @else
                            <div class="thumb d-flex text-secondary"><i class="bi bi-image m-auto"></i></div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $product->name }}
                            @if ($product->is_featured)<span class="badge text-bg-warning ms-1">Pilihan</span>@endif
                        </div>
                        <div class="small text-secondary text-truncate" style="max-width:320px;">{{ $product->summary }}</div>
                    </td>
                    <td>{{ $product->category_label }}</td>
                    <td>{{ $product->size }}</td>
                    <td><span class="badge text-bg-dark">{{ $product->grade }}</span></td>
                    <td class="text-end text-nowrap">{{ $product->price_label }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil-square"></i></a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus produk &quot;{{ addslashes($product->name) }}&quot;? Foto yang diunggah juga akan dihapus.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-secondary py-5">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <small class="text-secondary">Total {{ $products->total() }} produk</small>
        @if ($products->hasPages()) {{ $products->links() }} @endif
    </div>
</div>

@endsection
