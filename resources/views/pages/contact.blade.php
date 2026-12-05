@extends('layouts.app')

@section('title', 'Kontak')
@section('description', 'Hubungi Raffa Thrift lewat WhatsApp, TikTok, atau formulir untuk menanyakan stok dan produk.')

@section('content')

<header class="page-header">
    <div class="container position-relative" style="z-index:1;">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">Kontak</li>
            </ol>
        </nav>
        <h1 class="page-title mb-2">Kontak</h1>
        <p class="mb-0 text-muted-2">Tanya stok, ukuran, atau kondisi barang. Kami balas secepatnya.</p>
    </div>
</header>

<section class="section pt-4">
    <div class="container">
        <div class="row g-4 g-lg-5">

            {{-- Form --}}
            <div class="col-lg-7">
                <div class="cta-band">
                    <h2 class="h4 mb-4">Kirim pesan</h2>

                    @if (session('success'))
                        <div class="alert alert-secondary d-flex gap-2" role="alert">
                            <i class="bi bi-check-circle-fill"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger" role="alert">Mohon periksa kembali isian Anda.</div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" novalidate>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" value="{{ old('name') }}"
                                       class="form-control @error('name') is-invalid @enderror" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="phone" class="form-label">Nomor WhatsApp</label>
                                <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                       class="form-control @error('phone') is-invalid @enderror">
                                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="subject" class="form-label">Subjek <span class="text-danger">*</span></label>
                                <input type="text" id="subject" name="subject" value="{{ old('subject') }}"
                                       class="form-control @error('subject') is-invalid @enderror" required>
                                @error('subject') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                                <textarea id="message" name="message" rows="5"
                                          class="form-control @error('message') is-invalid @enderror"
                                          placeholder="Tulis produk yang kamu taksir, ukuran, dan pertanyaanmu…" required>{{ old('message') }}</textarea>
                                @error('message') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-raffa btn-lg"><i class="bi bi-send me-1"></i> Kirim Pesan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Info --}}
            <div class="col-lg-5">
                <div class="cta-band mb-4">
                    <h2 class="h4 mb-4">Cara tercepat</h2>
                    <ul class="list-unstyled d-grid gap-3 mb-0">
                        <li class="d-flex gap-3">
                            <i class="bi bi-whatsapp fs-5"></i>
                            <div>
                                <strong class="d-block">WhatsApp</strong>
                                <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener">{{ config('company.whatsapp_display') }}</a>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-tiktok fs-5"></i>
                            <div>
                                <strong class="d-block">TikTok</strong>
                                <a href="{{ config('company.tiktok') }}" target="_blank" rel="noopener">{{ config('company.tiktok_handle') }}</a>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-geo-alt fs-5"></i>
                            <div>
                                <strong class="d-block">Alamat</strong>
                                <a href="{{ config('company.maps_url') }}" target="_blank" rel="noopener">{{ config('company.address') }}</a>
                            </div>
                        </li>
                        <li class="d-flex gap-3">
                            <i class="bi bi-clock fs-5"></i>
                            <div>
                                <strong class="d-block">Jam buka</strong>
                                <span class="text-muted-2">{{ config('company.hours') }}</span>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="map-frame map-frame-sm">
                    <iframe src="{{ config('company.maps_embed') }}" title="Lokasi Raffa Thrift" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
