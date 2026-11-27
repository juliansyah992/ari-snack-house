@extends('layouts.app')

@section('title', $product->name . ' — Ari Snack House')

@section('content')
    <section class="py-5">
        <div class="container">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-decoration-none">Katalog Produk</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
                </ol>
            </nav>

            <!-- Product Detail Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="row g-0">
                    <div class="col-lg-6 bg-light d-flex align-items-center justify-content-center p-4">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="img-fluid rounded-3 shadow-sm" style="max-height: 440px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-lg-6 p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <span class="ash-category-badge mb-3 d-inline-block">
                                <i class="bi bi-tag me-1"></i>{{ $product->category?->name ?? 'Camilan' }}
                            </span>
                            <h1 class="fw-extrabold mb-3" style="color: var(--ash-navy);">{{ $product->name }}</h1>
                            <div class="fs-2 fw-extrabold mb-4" style="color: var(--ash-gold);">
                                {{ $product->formatted_price }}
                            </div>

                            <h6 class="fw-bold text-uppercase text-muted small mb-2">Deskripsi Produk</h6>
                            <p class="text-secondary lh-lg mb-4">
                                {{ $product->description ?: 'Camilan renyah dan lezat khas Ari Snack House yang dibuat dari bahan baku pilihan dan dikemas secara higienis.' }}
                            </p>

                            <div class="row g-3 mb-4">
                                <div class="col-6">
                                    <div class="p-3 rounded-3 bg-light border">
                                        <small class="text-muted d-block">Kualitas</small>
                                        <span class="fw-semibold text-dark"><i class="bi bi-patch-check-fill text-success me-1"></i>100% Halal &amp; Renyah</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="p-3 rounded-3 bg-light border">
                                        <small class="text-muted d-block">Kategori</small>
                                        <span class="fw-semibold text-dark">{{ $product->category?->name ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-3 pt-3 border-top">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-ash-navy px-4">
                                <i class="bi bi-arrow-left me-2"></i>Kembali ke Katalog
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Related Products -->
            @if($relatedProducts->isNotEmpty())
                <div class="mt-5 pt-3">
                    <h3 class="ash-section-title mb-2">Produk Sejenis Lainnya</h3>
                    <div class="ash-gold-line mb-4"></div>
                    <div class="row g-4">
                        @foreach($relatedProducts as $related)
                            @include('partials.product-card', ['product' => $related])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
