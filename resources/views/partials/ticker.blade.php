{{-- Pita teks berjalan di bagian paling atas --}}
@php($items = ['Aksesoris preloved pilihan', 'Satu barang satu cerita', 'Sudah dicuci & dicek', 'Hemat dan berkarakter', 'Tanya stok via WhatsApp'])
<div class="ticker" aria-hidden="true">
    <div class="ticker-track">
        @for ($i = 0; $i < 4; $i++)
            @foreach ($items as $item)
                <span>{{ $item }}</span><i>✦</i>
            @endforeach
        @endfor
    </div>
</div>
