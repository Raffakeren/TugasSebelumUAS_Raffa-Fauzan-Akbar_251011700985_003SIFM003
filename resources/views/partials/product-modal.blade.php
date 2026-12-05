{{-- Pop-up detail produk. Param: $product --}}
<div class="modal fade" id="produk-{{ $product->id }}" tabindex="-1" aria-labelledby="judul-{{ $product->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content">
            <button type="button" class="btn-close modal-x" data-bs-dismiss="modal" aria-label="Tutup"></button>
            <div class="row g-0">
                <div class="col-md-5">
                    <div class="modal-photo">
                        @if ($product->image_url)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
                        @else
                            <i class="bi bi-bag"></i>
                        @endif
                        <span class="grade-stamp">Grade {{ $product->grade }}</span>
                    </div>
                </div>

                <div class="col-md-7">
                    <div class="modal-body p-4 p-lg-5">
                        <p class="mono-label mb-2">NO. {{ $product->tag_number }} · {{ $product->category_label }}</p>
                        <h2 class="h3 mb-1" id="judul-{{ $product->id }}">{{ $product->name }}</h2>
                        <p class="tag-price fs-4 mb-3">{{ $product->price_label }}</p>

                        <p class="text-muted-2">{{ $product->description }}</p>

                        <dl class="spec-list">
                            <div><dt>Ukuran</dt><dd>{{ $product->size }}</dd></div>
                            <div><dt>Kondisi</dt><dd>Grade {{ $product->grade }}</dd></div>
                            <div><dt>Stok</dt><dd>1 pcs (thrift)</dd></div>
                        </dl>

                        @if (! empty($product->features))
                            <ul class="list-unstyled d-grid gap-2 mb-4">
                                @foreach ($product->features as $feature)
                                    <li class="d-flex gap-2"><i class="bi bi-check2-square"></i><span>{{ $feature }}</span></li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ $product->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-raffa">
                                <i class="bi bi-whatsapp me-1"></i> Tanya / Beli via WhatsApp
                            </a>
                            <button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
