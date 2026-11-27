@extends('layouts.app')

@section('title', 'Tentang Kami — Ari Snack House')

@section('content')
    <section class="py-5 text-white" style="background: linear-gradient(135deg, var(--ash-navy-dark), var(--ash-navy));">
        <div class="container">
            <h1 class="fw-extrabold mb-2">Tentang Ari Snack House</h1>
            <p class="text-white-50 mb-0">Mengenal lebih dekat UMKM makanan ringan pilihan keluarga Indonesia.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-5 mb-5">
                <div class="col-lg-6">
                    <span class="ash-category-badge mb-3 d-inline-block">Profil Usaha</span>
                    <h2 class="ash-section-title mb-3">Camilan Lezat, Teman Setiap Saat</h2>
                    <div class="ash-gold-line mb-4"></div>
                    <p class="text-secondary lh-lg">
                        <strong>Ari Snack House</strong> merupakan usaha UMKM yang bergerak di bidang makanan ringan dan camilan modern. Kami menghadirkan berbagai pilihan camilan favorit seperti keripik pisang, basreng pedas, makaroni balado, stik cokelat, hingga keripik singkong keju dengan harga terjangkau.
                    </p>
                    <p class="text-secondary lh-lg mb-0">
                        Berawal dari kecintaan terhadap jajanan lokal Nusantara, Ari Snack House berkomitmen memproduksi dan mengemas camilan dengan standar kebersihan yang terjaga agar setiap gigitan selalu renyah, gurih, dan memuaskan.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="ash-stat-card text-center h-100">
                                <div class="fs-2 fw-extrabold" style="color: var(--ash-navy);">{{ $totalProducts }}+</div>
                                <div class="text-muted small">Varian Produk</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="ash-stat-card text-center h-100">
                                <div class="fs-2 fw-extrabold" style="color: var(--ash-gold);">{{ $totalCategories }}</div>
                                <div class="text-muted small">Kategori Camilan</div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="ash-stat-card">
                                <h6 class="fw-bold mb-2" style="color: var(--ash-navy);"><i class="bi bi-clock-history me-2 text-warning"></i>Sejarah Singkat</h6>
                                <p class="text-muted small mb-0">
                                    Didirikan sebagai UMKM kuliner lokal, Ari Snack House terus berinovasi menggabungkan resep tradisional dengan pengemasan modern agar mudah dinikmati oleh pelajar, pekerja, maupun keluarga.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visi & Misi -->
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="ash-card p-4 h-100">
                        <div class="ash-feature-icon mb-3"><i class="bi bi-eye"></i></div>
                        <h4 class="fw-bold mb-3" style="color: var(--ash-navy);">Visi</h4>
                        <p class="text-secondary mb-0">
                            Menjadi UMKM makanan ringan terpercaya yang dikenal luas karena kualitas rasa, kerenyahan produk, serta harga yang bersahabat bagi seluruh lapisan masyarakat.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="ash-card p-4 h-100">
                        <div class="ash-feature-icon mb-3"><i class="bi bi-bullseye"></i></div>
                        <h4 class="fw-bold mb-3" style="color: var(--ash-navy);">Misi</h4>
                        <ul class="text-secondary mb-0 ps-3 d-flex flex-column gap-2">
                            <li>Menggunakan bahan baku pilihan yang segar dan halal.</li>
                            <li>Menjaga kebersihan proses produksi dan kualitas kemasan.</li>
                            <li>Menghadirkan variasi rasa camilan yang terus mengikuti selera pelanggan.</li>
                            <li>Memberikan pelayanan ramah dan harga terjangkau untuk semua kalangan.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
