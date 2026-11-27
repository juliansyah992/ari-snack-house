@extends('layouts.app')

@section('title', 'Katalog Produk — Ari Snack House')

@section('content')
    <!-- Page Header -->
    <section class="py-5 text-white" style="background: linear-gradient(135deg, var(--ash-navy-dark), var(--ash-navy));">
        <div class="container">
            <h1 class="fw-extrabold mb-2">Katalog Produk</h1>
            <p class="text-white-50 mb-0">Temukan camilan favorit Anda dari berbagai kategori pilihan Ari Snack House.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <!-- Search & Filter Bar -->
            <div class="card border-0 shadow-sm rounded-4 p-3 p-md-4 mb-4">
                <form action="{{ route('products.index') }}" method="GET" class="row g-3 align-items-center">
                    <div class="col-md-6">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" value="{{ $search }}" class="form-control border-start-0 ps-0" placeholder="Cari keripik pisang, basreng, makaroni...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select name="category" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) $categoryId === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->products_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-ash-navy">
                            <i class="bi bi-funnel me-1"></i> Filter
                        </button>
                    </div>
                </form>

                <!-- Quick Category Pills -->
                <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top">
                    <a href="{{ route('products.index', array_filter(['search' => $search])) }}"
                       class="btn btn-sm rounded-pill {{ !$categoryId ? 'btn-ash-navy' : 'btn-outline-secondary' }}">
                        Semua
                    </a>
                    @foreach($categories as $category)
                        <a href="{{ route('products.index', array_filter(['category' => $category->id, 'search' => $search])) }}"
                           class="btn btn-sm rounded-pill {{ (string) $categoryId === (string) $category->id ? 'btn-ash-navy' : 'btn-outline-secondary' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach

                    @if($search !== '' || $categoryId)
                        <a href="{{ route('products.index') }}" class="btn btn-sm btn-link text-danger text-decoration-none ms-auto">
                            <i class="bi bi-x-circle me-1"></i>Reset Filter
                        </a>
                    @endif
                </div>
            </div>

            <!-- Product Grid -->
            @if($products->isEmpty())
                <div class="text-center py-5 bg-white rounded-4 border">
                    <i class="bi bi-basket text-muted" style="font-size: 3rem;"></i>
                    <h5 class="fw-bold mt-3">Produk tidak ditemukan</h5>
                    <p class="text-muted mb-3">Coba kata kunci lain atau lihat seluruh kategori produk kami.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-ash-navy">Tampilkan Semua Produk</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($products as $product)
                        @include('partials.product-card', ['product' => $product])
                    @endforeach
                </div>

                <div class="mt-5 d-flex justify-content-center">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>
    </section>
@endsection
