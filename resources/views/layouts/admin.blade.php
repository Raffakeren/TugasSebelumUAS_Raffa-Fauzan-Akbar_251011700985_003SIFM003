<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config('company.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    {{-- Bootstrap 5 + Bootstrap Icons (CDN) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body { background: #f4f5f7; }
        .sidebar-wrap { --bs-offcanvas-width: 260px; }
        .sidebar { background: #16181d; color: #cfd2d8; min-height: 100vh; flex: 1 1 auto; overflow-y: auto; }
        .sidebar .brand { color: #fff; text-decoration: none; letter-spacing: .04em; }
        .sidebar .nav-link { color: #aab0ba; border-radius: .5rem; padding: .6rem .85rem; display: flex; align-items: center; gap: .65rem; }
        .sidebar .nav-link:hover { background: #22252c; color: #fff; }
        .sidebar .nav-link.active { background: #fff; color: #16181d; font-weight: 600; }
        .sidebar .nav-label { font-size: .7rem; letter-spacing: .12em; text-transform: uppercase; color: #6c727d; padding: 0 .85rem; margin: 1.1rem 0 .4rem; }
        @media (min-width: 992px) {
            .sidebar-wrap { flex: 0 0 260px; width: 260px; align-self: flex-start; position: sticky !important; top: 0; }
        }
        .stat-card { border: 0; border-radius: .9rem; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .stat-icon { width: 3rem; height: 3rem; display: grid; place-items: center; border-radius: .75rem; font-size: 1.4rem; }
        .thumb { width: 56px; height: 56px; object-fit: cover; border-radius: .5rem; background: #e9ecef; }
        .thumb-lg { width: 100%; max-height: 220px; object-fit: cover; border-radius: .6rem; background: #e9ecef; }
        .table > :not(caption) > * > * { vertical-align: middle; }
        .card { border-radius: .9rem; border: 0; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    </style>
</head>
<body>
<div class="d-flex">

    {{-- ============ SIDEBAR (offcanvas di layar kecil) ============ --}}
    <aside class="offcanvas-lg offcanvas-start sidebar-wrap" tabindex="-1" id="adminSidebar" aria-label="Menu admin">
        <div class="sidebar d-flex flex-column p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <a href="{{ route('admin.dashboard') }}" class="brand d-flex align-items-center gap-2 fw-bold fs-5">
                    <i class="bi bi-bag-heart-fill"></i> {{ config('company.name') }}
                </a>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Tutup"></button>
            </div>

            <ul class="nav nav-pills flex-column gap-1">
                <li><a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
            </ul>

            <div class="nav-label">Kelola Konten</div>
            <ul class="nav nav-pills flex-column gap-1">
                <li><a class="nav-link {{ request()->routeIs('admin.profile.*') ? 'active' : '' }}" href="{{ route('admin.profile.edit') }}"><i class="bi bi-building"></i> Profil Perusahaan</a></li>
                <li><a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}"><i class="bi bi-newspaper"></i> Artikel / Berita</a></li>
                <li><a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i> Produk</a></li>
                <li><a class="nav-link {{ request()->routeIs('admin.galleries.*') ? 'active' : '' }}" href="{{ route('admin.galleries.index') }}"><i class="bi bi-images"></i> Galeri</a></li>
            </ul>

            <div class="nav-label">Lainnya</div>
            <ul class="nav nav-pills flex-column gap-1">
                <li><a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right"></i> Lihat Website</a></li>
            </ul>

            <div class="mt-auto pt-4">
                <div class="small text-secondary mb-2 text-truncate"><i class="bi bi-person-circle me-1"></i>{{ $adminUser->name ?? 'Admin' }}</div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100"><i class="bi bi-box-arrow-right me-1"></i> Logout</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ============ KONTEN ============ --}}
    <div class="flex-grow-1" style="min-width:0;">
        <nav class="navbar bg-white border-bottom d-lg-none sticky-top">
            <div class="container-fluid">
                <button class="btn btn-outline-dark btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Buka menu">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <span class="navbar-brand mb-0 h6">@yield('title', 'Admin')</span>
                <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary btn-sm" aria-label="Logout"><i class="bi bi-box-arrow-right"></i></button>
                </form>
            </div>
        </nav>

        <main class="p-3 p-lg-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h1 class="h3 mb-0">@yield('title', 'Admin')</h1>
                    @hasSection('subtitle')<p class="text-secondary mb-0">@yield('subtitle')</p>@endif
                </div>
                @yield('actions')
            </div>

            @include('admin._flash')

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Pratinjau gambar sebelum diunggah.
    document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
        input.addEventListener('change', function () {
            var target = document.querySelector(input.dataset.preview);
            if (!target || !input.files || !input.files[0]) return;
            target.src = URL.createObjectURL(input.files[0]);
            target.classList.remove('d-none');
        });
    });
</script>
@stack('scripts')
</body>
</html>
