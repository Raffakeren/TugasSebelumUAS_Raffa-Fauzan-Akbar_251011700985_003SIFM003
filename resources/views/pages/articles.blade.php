@extends('layouts.app')

@section('title', 'Artikel')
@section('description', 'Tips, panduan, dan cerita seputar thrift dari ' . config('company.name') . '.')

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Artikel</li>
            </ol>
        </nav>
        <h1 class="page-title mb-2">Artikel</h1>
        <p class="mb-0 text-muted-2">Tips, panduan, dan cerita seputar dunia thrift.</p>
    </div>
</header>

<section class="section pt-4">
    <div class="container">
        <div class="row g-4">
            @forelse ($articles as $article)
                <div class="col-md-6 col-lg-4">
                    @include('partials.article-card', ['article' => $article])
                </div>
            @empty
                <div class="col-12">
                    <div class="cta-band text-center">
                        <h2 class="h4 mb-0">Belum ada artikel yang dipublikasikan.</h2>
                    </div>
                </div>
            @endforelse
        </div>

        @if ($articles->hasPages())
            <div class="d-flex justify-content-center mt-5">{{ $articles->links() }}</div>
        @endif
    </div>
</section>

@endsection
