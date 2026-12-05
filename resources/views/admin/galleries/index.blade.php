@extends('layouts.admin')

@section('title', 'Galeri')
@section('subtitle', 'Kelola foto galeri toko dan katalog.')

@section('actions')
    <a href="{{ route('admin.galleries.create') }}" class="btn btn-dark"><i class="bi bi-plus-lg me-1"></i> Tambah Foto</a>
@endsection

@section('content')

<div class="row g-3">
    @forelse ($galleries as $gallery)
        <div class="col-sm-6 col-lg-4 col-xxl-3">
            <div class="card h-100">
                <img src="{{ $gallery->image_url }}" class="card-img-top" alt="{{ $gallery->title }}" style="aspect-ratio:4/3;object-fit:cover;">
                <div class="card-body">
                    <h2 class="h6 mb-1">{{ $gallery->title }}</h2>
                    <p class="small text-secondary mb-0">{{ \Illuminate\Support\Str::limit((string) $gallery->description, 80) ?: '—' }}</p>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <a href="{{ route('admin.galleries.edit', $gallery) }}" class="btn btn-sm btn-outline-primary flex-fill"><i class="bi bi-pencil-square me-1"></i> Ubah</a>
                    <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="flex-fill"
                          onsubmit="return confirm('Hapus foto &quot;{{ addslashes($gallery->title) }}&quot;? File gambar juga akan dihapus.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger w-100"><i class="bi bi-trash me-1"></i> Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card"><div class="card-body text-center text-secondary py-5">Belum ada foto galeri.</div></div>
        </div>
    @endforelse
</div>

@if ($galleries->hasPages())
    <div class="mt-4">{{ $galleries->links() }}</div>
@endif

@endsection
