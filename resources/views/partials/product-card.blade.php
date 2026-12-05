{{-- Kartu produk berbentuk label gantung. Param: $product. Klik "Lihat Detail" membuka pop-up. --}}
<article class="hang-tag h-100">
    <div class="tag-body d-flex flex-column h-100">
        <div class="tag-meta">
            <span>NO. {{ $product->tag_number }}</span>
            <span>{{ $product->category_label }}</span>
        </div>

        <button type="button" class="tag-photo" data-bs-toggle="modal" data-bs-target="#produk-{{ $product->id }}"
                aria-label="Lihat detail {{ $product->name }}">
            @if ($product->image_url)
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
            @else
                <i class="bi bi-bag"></i>
            @endif
            <span class="grade-stamp">Grade {{ $product->grade }}</span>
        </button>

        <h3 class="tag-name">{{ $product->name }}</h3>
        <p class="tag-summary">{{ $product->summary }}</p>

        <div class="tag-foot mt-auto">
            <span class="tag-price">{{ $product->price_label }}</span>
            <div class="d-flex gap-1"><form action="{{ route('cart.add', $product->id) }}" method="POST">@csrf<button type="submit" class="btn btn-raffa btn-sm">+ Keranjang</button></form><button type="button" class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#produk-{{ $product->id }}">Detail</button></div>
        </div>
    </div>
</article>

