@extends('admin.layouts.app')
@section('title', 'Pesanan Checkout')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 fw-bold mb-0">Data Pesanan Checkout & Ongkir</h1>
</div>
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
<div class="card border-0 shadow-sm"><div class="card-body table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Pembeli</th>
                <th>Kota & Alamat</th>
                <th>Produk</th>
                <th>Ongkir</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
            <tr>
                <td class="fw-bold">#ORD-{{ $o->id }}</td>
                <td><strong>{{ $o->customer_name }}</strong><br><small class="text-muted">{{ $o->customer_phone }}</small></td>
                <td><span class="badge bg-secondary">{{ $o->city }}</span><br><small>{{ $o->customer_address }}</small></td>
                <td>
                    <ul class="mb-0 ps-3 small">
                        @foreach($o->items ?? [] as $item)
                            <li>{{ $item['name'] }} (x{{ $item['qty'] }})</li>
                        @endforeach
                    </ul>
                </td>
                <td>Rp {{ number_format($o->shipping_cost, 0, ',', '.') }}</td>
                <td class="fw-bold">Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                <td>
                    <form action="{{ route('admin.orders.status', $o) }}" method="POST" class="d-flex gap-1">
                        @csrf @method('PATCH')
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            @foreach(['Baru', 'Diproses', 'Dikirim', 'Selesai'] as $st)
                                <option value="{{ $st }}" {{ $o->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                <td>
                    <form action="{{ route('admin.orders.destroy', $o) }}" method="POST" onsubmit="return confirm('Hapus pesanan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada pesanan checkout masuk.</td></tr>
            @endforelse
        </tbody>
    </table>
</div></div>
@endsection