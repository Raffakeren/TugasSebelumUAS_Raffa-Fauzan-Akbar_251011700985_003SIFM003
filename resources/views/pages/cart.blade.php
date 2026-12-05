@extends('layouts.app')
@section('title', 'Keranjang & Cek Ongkir — Raffa Thrift')
@section('content')
<section class="py-5"><div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h2 fw-bold mb-0">Keranjang & Cek Ongkir</h1>
        <a href="{{ route('products.index') }}" class="btn btn-outline-light btn-sm">Lanjut Belanja</a>
    </div>
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(empty($cart))
        <div class="p-5 text-center border border-secondary rounded bg-dark">
            <h3 class="h5">Keranjang masih kosong</h3>
            <a href="{{ route('products.index') }}" class="btn btn-light mt-2">Pilih Produk Thrift</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-7"><div class="border border-secondary rounded p-3 bg-dark">
                @foreach($cart as $id => $item)
                <div class="d-flex justify-content-between align-items-center border-bottom border-secondary py-3">
                    <div>
                        <h5 class="h6 fw-bold mb-1">{{ $item['name'] }}</h5>
                        <small class="text-secondary">Grade {{ $item['grade'] }} • Qty: {{ $item['qty'] }} • Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</small>
                    </div>
                    <form action="{{ route('cart.remove', $id) }}" method="POST">@csrf<button class="btn btn-outline-danger btn-sm">Hapus</button></form>
                </div>
                @endforeach
                <div class="pt-3">
                    <div class="d-flex justify-content-between text-secondary mb-1"><span>Subtotal Produk</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                    <div class="d-flex justify-content-between text-secondary mb-2"><span>Estimasi Ongkir</span><span id="ongkirText">Rp 10.000</span></div>
                    <div class="d-flex justify-content-between border-top border-secondary pt-2"><span class="fw-bold">Total Pembayaran</span><span class="h4 fw-bold mb-0" id="totalText">Rp {{ number_format($subtotal + 10000, 0, ',', '.') }}</span></div>
                </div>
            </div></div>
            <div class="col-lg-5"><div class="border border-secondary rounded p-4 bg-dark">
                <h4 class="h5 fw-bold mb-3">Data Pengiriman & Checkout</h4>
                <form action="{{ route('cart.checkout') }}" method="POST">@csrf
                    <div class="mb-3"><label class="form-label">Nama Lengkap *</label><input type="text" name="customer_name" class="form-control bg-black text-light border-secondary" required></div>
                    <div class="mb-3"><label class="form-label">No. WhatsApp *</label><input type="text" name="customer_phone" class="form-control bg-black text-light border-secondary" required placeholder="08xxxxxxxxxx"></div>
                    <div class="mb-3"><label class="form-label">Kota Tujuan (Cek Ongkir) *</label>
                        <select name="city" id="citySelect" class="form-select bg-black text-light border-secondary" required>
                            @foreach($rates as $city => $cost)
                                <option value="{{ $city }}" data-cost="{{ $cost }}">{{ $city }} (+Rp {{ number_format($cost, 0, ',', '.') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">Alamat Lengkap *</label><textarea name="customer_address" rows="2" class="form-control bg-black text-light border-secondary" required></textarea></div>
                    <div class="mb-3"><label class="form-label">Catatan (Opsional)</label><input type="text" name="notes" class="form-control bg-black text-light border-secondary"></div>
                    <button type="submit" class="btn btn-success w-100 fw-bold"><i class="bi bi-whatsapp me-1"></i> Simpan Pesanan & Checkout WA</button>
                </form>
            </div></div>
        </div>
        <script>
            const sub = {{ $subtotal }};
            const sel = document.getElementById('citySelect');
            sel.addEventListener('change', function() {
                const cost = parseInt(this.options[this.selectedIndex].dataset.cost || 0);
                document.getElementById('ongkirText').innerText = 'Rp ' + cost.toLocaleString('id-ID');
                document.getElementById('totalText').innerText = 'Rp ' + (sub + cost).toLocaleString('id-ID');
            });
        </script>
    @endif
</div></section>
@endsection