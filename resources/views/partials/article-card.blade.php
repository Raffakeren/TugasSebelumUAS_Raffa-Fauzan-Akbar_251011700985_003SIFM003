{{-- Kartu artikel. Param: $article --}}
<article class="point d-flex flex-column h-100 p-0">
    <a href="{{ route('articles.show', $article->slug) }}" class="d-block text-decoration-none" aria-label="Baca {{ $article->title }}">
        @if ($article->image_url)
            <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy"
                 style="width:100%;aspect-ratio:16/10;object-fit:cover;display:block;border-bottom:1px solid var(--k-600);">
        @else
            <div class="d-grid text-muted-2" style="aspect-ratio:16/10;place-items:center;font-size:2.5rem;border-bottom:1px dashed var(--g-500);">
                <i class="bi bi-newspaper"></i>
            </div>
        @endif
    </a>

    <div class="p-4 d-flex flex-column flex-grow-1">
        <span class="mono-label mb-2">{{ $article->published_at->translatedFormat('d F Y') }}</span>
        <h3 class="h5 mb-2">
            <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none">{{ $article->title }}</a>
        </h3>
        <p class="text-muted-2 small mb-3">{{ $article->summary }}</p>
        <a href="{{ route('articles.show', $article->slug) }}" class="mt-auto small fw-bold text-decoration-none">
            Baca selengkapnya <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
</article>
