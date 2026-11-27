<div class="col-sm-6 col-lg-4">
    <div class="ash-card h-100 d-flex flex-column">
        <a href="{{ route('products.show', $product) }}" class="ash-product-img-wrap d-block">
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
        </a>
        <div class="p-4 d-flex flex-column flex-grow-1">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="ash-category-badge">
                    {{ $product->category?->name ?? 'Camilan' }}
                </span>
            </div>
            <h5 class="fw-bold mb-2 text-dark">
                <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                    {{ $product->name }}
                </a>
            </h5>
            <p class="text-muted small mb-4 flex-grow-1">
                {{ \Illuminate\Support\Str::limit($product->description ?: 'Camilan renyah dan lezat pilihan dari Ari Snack House.', 90) }}
            </p>
            <div class="d-flex align-items-center justify-content-between pt-3 border-top">
                <span class="ash-price">{{ $product->formatted_price }}</span>
                <a href="{{ route('products.show', $product) }}" class="btn btn-outline-ash-navy btn-sm px-3">
                    Detail <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
