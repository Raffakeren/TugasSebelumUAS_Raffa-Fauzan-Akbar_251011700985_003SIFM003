@extends('layouts.admin')

@section('title', 'Artikel / Berita')
@section('subtitle', 'Kelola artikel, berita, dan tips thrift.')

@section('actions')
    <a href="{{ route('admin.articles.create') }}" class="btn btn-dark"><i class="bi bi-plus-lg me-1"></i> Tambah Artikel</a>
@endsection

@section('content')

<div class="card">
    <div class="card-body border-bottom">
        <form method="GET" action="{{ route('admin.articles.index') }}" class="row g-2">
            <div class="col-sm-8 col-md-6">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul artikel...">
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-dark" type="submit"><i class="bi bi-search"></i> Cari</button>
                @if (request()->filled('q'))<a href="{{ route('admin.articles.index') }}" class="btn btn-link">Reset</a>@endif
            </div>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th style="width:70px">Gambar</th><th>Judul</th><th>Tanggal Publikasi</th><th class="text-end" style="width:170px">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($articles as $article)
                <tr>
                    <td>
                        @if ($article->image_url)
                            <img src="{{ $article->image_url }}" alt="" class="thumb">
                        @else
                            <div class="thumb d-flex text-secondary"><i class="bi bi-image m-auto"></i></div>
                        @endif
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $article->title }}</div>
                        <div class="small text-secondary">/artikel/{{ $article->slug }}</div>
                    </td>
                    <td class="text-nowrap">
                        {{ $article->published_at->translatedFormat('d F Y') }}
                        @if ($article->published_at->isFuture())<span class="badge text-bg-warning ms-1">Terjadwal</span>@endif
                    </td>
                    <td class="text-end text-nowrap">
                        @unless ($article->published_at->isFuture())
                            <a href="{{ route('articles.show', $article->slug) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" title="Lihat di website"><i class="bi bi-eye"></i></a>
                        @endunless
                        <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil-square"></i></a>
                        <form action="{{ route('admin.articles.destroy', $article) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus artikel &quot;{{ addslashes($article->title) }}&quot;? Gambar juga akan dihapus.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-secondary py-5">Belum ada artikel.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($articles->hasPages())
        <div class="card-footer bg-white">{{ $articles->links() }}</div>
    @endif
</div>

@endsection
