@extends('layouts.admin')

@section('title', 'Dashboard Admin — Ari Snack House')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="ash-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Total Produk</div>
                    <div class="fs-2 fw-extrabold" style="color: var(--ash-navy);">{{ $totalProducts }}</div>
                </div>
                <div class="ash-stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-box-seam"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ash-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Total Kategori</div>
                    <div class="fs-2 fw-extrabold" style="color: var(--ash-navy);">{{ $totalCategories }}</div>
                </div>
                <div class="ash-stat-icon bg-warning bg-opacity-25 text-warning-emphasis">
                    <i class="bi bi-tags"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="ash-stat-card d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small fw-semibold mb-1">Rata-rata Harga</div>
                    <div class="fs-2 fw-extrabold" style="color: var(--ash-navy);">Rp{{ number_format($averagePrice, 0, ',', '.') }}</div>
                </div>
                <div class="ash-stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Recent Products -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color: var(--ash-navy);">Produk Terbaru</h6>
                    <a href="{{ route('admin.products.create') }}" class="btn btn-ash-gold btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>Tambah Produk
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Produk</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentProducts as $product)
                                <tr>
                                    <td class="ps-4">
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="rounded-3 object-fit-cover" width="48" height="48">
                                            <span class="fw-semibold">{{ $product->name }}</span>
                                        </div>
                                    </td>
                                    <td><span class="ash-category-badge">{{ $product->category?->name ?? '-' }}</span></td>
                                    <td class="fw-semibold">{{ $product->formatted_price }}</td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Belum ada data produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Category Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0" style="color: var(--ash-navy);">Ringkasan Kategori</h6>
                    <a href="{{ route('admin.categories.index') }}" class="small text-decoration-none">Kelola</a>
                </div>
                <div class="card-body p-4">
                    <ul class="list-group list-group-flush">
                        @forelse($categories as $category)
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span class="fw-medium">{{ $category->name }}</span>
                                <span class="badge rounded-pill text-bg-dark">{{ $category->products_count }} produk</span>
                            </li>
                        @empty
                            <li class="list-group-item px-0 text-muted text-center">Belum ada kategori.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
@endsection
