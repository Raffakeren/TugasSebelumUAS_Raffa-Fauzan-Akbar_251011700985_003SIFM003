<footer class="site-footer">
    <div class="container">
        <div class="footer-mark" aria-hidden="true">RAFFA THRIFT</div>

        <div class="row g-4 pb-4 position-relative">
            <div class="col-lg-5">
                <div class="d-flex align-items-center gap-2 mb-3">
                    @include('partials.logo', ['uid' => 'ftr', 'size' => 40])
                    <strong class="fs-5 text-white">{{ config('company.name') }}</strong>
                </div>
                <p class="mb-0" style="max-width: 26rem;">
                    {{ config('company.tagline') }}. Aksesoris pakaian bekas berkualitas yang sudah diseleksi, dicuci, dan siap dipakai.
                </p>
            </div>

            <div class="col-6 col-lg-3">
                <h6 class="mb-3">Menu</h6>
                <ul class="list-unstyled mb-0 d-grid gap-2">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a href="{{ route('products.index') }}">Produk</a></li>
                    <li><a href="{{ route('articles.index') }}">Artikel</a></li>
                    <li><a href="{{ route('gallery.index') }}">Galeri</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>

            <div class="col-6 col-lg-4">
                <h6 class="mb-3">Temukan kami</h6>
                <ul class="list-unstyled mb-0 d-grid gap-2">
                    <li class="d-flex gap-2"><i class="bi bi-geo-alt"></i>
                        <a href="{{ config('company.maps_url') }}" target="_blank" rel="noopener">{{ config('company.address') }}</a>
                    </li>
                    <li class="d-flex gap-2"><i class="bi bi-whatsapp"></i>
                        <a href="https://wa.me/{{ config('company.whatsapp') }}" target="_blank" rel="noopener">{{ config('company.whatsapp_display') }}</a>
                    </li>
                    <li class="d-flex gap-2"><i class="bi bi-tiktok"></i>
                        <a href="{{ config('company.tiktok') }}" target="_blank" rel="noopener">{{ config('company.tiktok_handle') }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom py-3 small d-flex flex-column flex-md-row justify-content-between gap-1">
            <span>&copy; {{ date('Y') }} {{ config('company.name') }}. Hak cipta dilindungi.</span>
            <span>Aksesoris pakaian thrift</span>
        </div>
    </div>
</footer>
