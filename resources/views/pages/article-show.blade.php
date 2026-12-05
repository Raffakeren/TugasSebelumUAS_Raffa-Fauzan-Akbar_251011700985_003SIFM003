@extends('layouts.app')

@section('title', $article->title)
@section('description', $article->summary)

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Artikel</a></li>
                <li class="breadcrumb-item active" aria-current="page">Detail</li>
            </ol>
        </nav>
        <span class="mono-label d-block mb-2">{{ $article->published_at->translatedFormat('d F Y') }}</span>
        <h1 class="section-title mb-0" style="max-width:48rem;">{{ $article->title }}</h1>
    </div>
</header>

<section class="section pt-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                @if ($article->image_url)
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="img-fluid mb-4 w-100"
                         style="max-height:460px;object-fit:cover;border:1px solid var(--k-600);">
                @endif

                <div class="fs-6" style="line-height:1.8;">
                    @foreach (preg_split('/\R{2,}/', trim($article->content)) as $paragraph)
                        <p>{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                </div>

                <a href="{{ route('articles.index') }}" class="btn btn-ghost mt-3"><i class="bi bi-arrow-left me-1"></i> Semua Artikel</a>
            </div>
        </div>

        @if ($others->isNotEmpty())
            <div class="mt-5 pt-4 border-top" style="border-color:var(--k-700)!important;">
                <span class="mono-label d-block mb-2">// Baca juga</span>
                <div class="row g-4 mt-1">
                    @foreach ($others as $other)
                        <div class="col-md-4">
                            @include('partials.article-card', ['article' => $other])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@endsection
