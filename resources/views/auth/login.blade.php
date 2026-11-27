@extends('layouts.app')

@section('title', 'Login Admin — Ari Snack House')

@section('content')
<section class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="p-4 text-center text-white" style="background: linear-gradient(135deg, var(--ash-navy-dark), var(--ash-navy));">
                        <span class="ash-brand-badge mx-auto mb-3">AS</span>
                        <h4 class="fw-bold mb-1">Panel Admin</h4>
                        <p class="small text-white-50 mb-0">Masuk untuk mengelola produk &amp; kategori Ari Snack House</p>
                    </div>

                    <div class="card-body p-4 p-md-5 bg-white">
                        @if($errors->any())
                            <div class="alert alert-danger border-0 small">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.submit') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">Email Admin</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="admin@arisnackhouse.com" required autofocus>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                                    <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                <label class="form-check-label small text-muted" for="remember">
                                    Ingat saya di perangkat ini
                                </label>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-ash-navy py-2">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Dashboard
                                </button>
                            </div>
                        </form>

                        <div class="text-center pt-3 border-top">
                            <a href="{{ route('home') }}" class="small text-decoration-none text-muted">
                                <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
