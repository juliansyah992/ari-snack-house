@extends('layouts.app')

@section('title', 'Ari Snack House — Camilan Lezat, Teman Setiap Saat')

@section('content')
    <!-- Hero Section -->
    <section class="ash-hero">
        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="ash-hero-pill mb-3">
                        <i class="bi bi-stars"></i> UMKM Makanan Ringan Pilihan
                    </span>
                    <h1 class="display-5 fw-bolder mb-3 lh-sm">
                        Camilan Lezat, <span style="color: var(--ash-gold-light);">Teman Setiap Saat.</span>
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        Ari Snack House menghadirkan aneka makanan ringan seperti keripik pisang, basreng pedas, makaroni balado, dan camilan manis lainnya yang renyah, higienis, dan ramah di kantong.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('products.index') }}" class="btn btn-ash-gold btn-lg">
                            <i class="bi bi-bag-heart me-2"></i>Lihat Katalog Produk
                        </a>
                        <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg rounded-3 px-4">
                            Tentang Kami
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('images/hero-snacks.svg') }}" alt="Aneka Camilan Ari Snack House" class="img-fluid ash-hero-image">
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan Section -->
    <section class="py-5">
        <div class="container py-3">
            <div class="text-center mb-5">
                <h2 class="ash-section-title mb-2">Mengapa Memilih Ari Snack House?</h2>
                <div class="ash-gold-line mx-auto mb-3"></div>
                <p class="text-muted mx-auto" style="max-width: 600px;">
                    Kami menjaga cita rasa autentik, kerenyahan tahan lama, dan kualitas bahan baku terbaik untuk setiap kemasan.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="ash-card p-4 h-100">
                        <div class="ash-feature-icon mb-3"><i class="bi bi-award"></i></div>
                        <h6 class="fw-bold mb-2">Bahan Pilihan</h6>
                        <p class="text-muted small mb-0">Diolah dari bahan baku segar berkualitas tanpa pengawet berbahaya.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="ash-card p-4 h-100">
                        <div class="ash-feature-icon mb-3"><i class="bi bi-fire"></i></div>
                        <h6 class="fw-bold mb-2">Rasa Autentik</h6>
                        <p class="text-muted small mb-0">Bumbu racikan khas mulai dari gurih, pedas nendang, hingga manis legit.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="ash-card p-4 h-100">
                        <div class="ash-feature-icon mb-3"><i class="bi bi-wallet2"></i></div>
                        <h6 class="fw-bold mb-2">Harga Terjangkau</h6>
                        <p class="text-muted small mb-0">Camilan premium dengan harga bersahabat untuk pelajar, mahasiswa, dan keluarga.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="ash-card p-4 h-100">
                        <div class="ash-feature-icon mb-3"><i class="bi bi-shield-check"></i></div>
                        <h6 class="fw-bold mb-2">Kemasan Higienis</h6>
                        <p class="text-muted small mb-0">Dikemas rapi dan kedap udara agar kerenyahan tetap terjaga hingga sampai ke tangan Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Produk Unggulan / Katalog Section -->
    <section class="py-5 bg-white border-top border-bottom">
        <div class="container py-3">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
                <div>
                    <h2 class="ash-section-title mb-2">Produk Unggulan Kami</h2>
                    <div class="ash-gold-line mb-2"></div>
                    <p class="text-muted mb-0">Pilihan camilan terfavorit pelanggan Ari Snack House.</p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-ash-navy">
                    Semua Produk <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            @if($featuredProducts->isEmpty())
                <div class="text-center py-5">
                    <p class="text-muted mb-0">Belum ada produk yang tersedia saat ini.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach($featuredProducts as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5">
        <div class="container">
            <div class="rounded-4 p-4 p-md-5 text-white d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-4" style="background: linear-gradient(135deg, var(--ash-navy) 0%, var(--ash-navy-light) 100%);">
                <div>
                    <h3 class="fw-bold mb-2">Siap Menemani Waktu Santai Anda?</h3>
                    <p class="text-white-50 mb-0">
                        Jelajahi seluruh varian rasa camilan gurih hingga manis di katalog lengkap Ari Snack House.
                    </p>
                </div>
                <a href="{{ route('products.index') }}" class="btn btn-ash-gold btn-lg flex-shrink-0">
                    Jelajahi Katalog <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </section>
@endsection
