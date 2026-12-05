{{-- Tombol WhatsApp mengambang. Klik -> muncul pop-up, lalu tombol "Mulai Chat" membuka WhatsApp. --}}
@php($waLink = 'https://wa.me/' . config('company.whatsapp') . '?text=' . rawurlencode('Halo Raffa Thrift, saya mau tanya soal produknya.'))
<div class="wa-widget" id="waWidget">
    <div class="wa-popup" id="waPopup" role="dialog" aria-label="Chat WhatsApp" hidden>
        <div class="wa-head">
            <span class="wa-avatar">@include('partials.logo', ['uid' => 'wa', 'size' => 30])</span>
            <div class="flex-grow-1">
                <strong class="d-block">{{ config('company.name') }}</strong>
                <small>Biasanya membalas dalam beberapa jam</small>
            </div>
            <button type="button" class="wa-close" data-wa-close aria-label="Tutup"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="wa-body">
            <p class="wa-bubble mb-2">Halo! 👋 Ada aksesoris yang kamu taksir? Barang thrift hanya 1 pcs, jadi tanya stoknya dulu ya.</p>
            <small class="text-white-50">{{ config('company.whatsapp_display') }}</small>
        </div>
        <div class="p-3 pt-0">
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-raffa w-100">
                <i class="bi bi-whatsapp me-1"></i> Mulai Chat
            </a>
        </div>
    </div>

    <button type="button" class="wa-fab" id="waToggle" aria-label="Chat via WhatsApp" aria-expanded="false" aria-controls="waPopup">
        <i class="bi bi-whatsapp wa-icon-open"></i>
        <i class="bi bi-x-lg wa-icon-close"></i>
    </button>
</div>
