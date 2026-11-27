<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ari Snack House - Camilan Lezat, Teman Setiap Saat')</title>
    <meta name="description" content="@yield('meta_description', 'Ari Snack House menyediakan berbagai makanan ringan seperti keripik pisang, basreng pedas, makaroni balado, dan camilan lezat lainnya dengan harga terjangkau.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top ash-navbar py-2">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <span class="ash-brand-badge">AS</span>
                <span>ARI SNACK HOUSE</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}">Katalog Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-ash-gold btn-sm px-3 py-2">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard Admin
                            </a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm px-3 py-2 rounded-3">
                            <i class="bi bi-shield-lock me-1"></i> Admin
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Flash Notification -->
    @if(session('success') || session('error'))
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert" data-auto-dismiss="true">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert" data-auto-dismiss="true">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="ash-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="ash-brand-badge">AS</span>
                        <h5 class="mb-0">ARI SNACK HOUSE</h5>
                    </div>
                    <p class="small mb-2 text-warning fw-semibold">Camilan Lezat, Teman Setiap Saat.</p>
                    <p class="small mb-0">
                        Usaha UMKM makanan ringan yang menghadirkan keripik pisang, basreng pedas, makaroni balado, stik cokelat, dan aneka camilan berkualitas dengan harga terjangkau.
                    </p>
                </div>

                <div class="col-6 col-lg-3">
                    <h6 class="mb-3">Navigasi</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="{{ route('home') }}"><i class="bi bi-chevron-right me-1"></i>Beranda</a></li>
                        <li><a href="{{ route('products.index') }}"><i class="bi bi-chevron-right me-1"></i>Katalog Produk</a></li>
                        <li><a href="{{ route('about') }}"><i class="bi bi-chevron-right me-1"></i>Tentang Kami</a></li>
                        <li><a href="{{ route('login') }}"><i class="bi bi-chevron-right me-1"></i>Login Admin</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-4">
                    <h6 class="mb-3">Informasi Usaha</h6>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><i class="bi bi-geo-alt-fill text-warning me-2"></i>Indonesia (UMKM Lokal Berkualitas)</li>
                        <li><i class="bi bi-clock-fill text-warning me-2"></i>Senin - Sabtu, 08.00 - 20.00 WIB</li>
                        <li><i class="bi bi-envelope-fill text-warning me-2"></i>halo@arisnackhouse.com</li>
                    </ul>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 small">
                <span>&copy; {{ date('Y') }} Ari Snack House. Seluruh hak cipta dilindungi.</span>
                <span class="mt-2 mt-sm-0 text-white-50">UMKM Makanan Ringan &amp; Camilan Modern</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
