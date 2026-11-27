@extends('layouts.admin')

@section('title', 'Tambah Produk — Ari Snack House')
@section('page_title', 'Tambah Produk Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-4">
                            <div class="col-md-7">
                                <div class="mb-3">
                                    <label for="name" class="form-label fw-semibold">Nama Produk <span class="text-danger">*</span></label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Contoh: Keripik Pisang Cokelat" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="row g-3 mb-3">
                                    <div class="col-sm-6">
                                        <label for="category_id" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>

                                    <div class="col-sm-6">
                                        <label for="price" class="form-label fw-semibold">Harga (Rp) <span class="text-danger">*</span></label>
                                        <input type="number" id="price" name="price" value="{{ old('price') }}" min="0" step="500" class="form-control @error('price') is-invalid @enderror" placeholder="15000" required>
                                        @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="description" class="form-label fw-semibold">Deskripsi Produk</label>
                                    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror" placeholder="Jelaskan rasa, tekstur, dan keunggulan produk...">{{ old('description') }}</textarea>
                                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="col-md-5">
                                <label for="imageInput" class="form-label fw-semibold">Foto Produk</label>
                                <div class="border rounded-4 p-3 text-center bg-light mb-3">
                                    <img id="imagePreview" src="{{ asset('images/placeholder-snack.svg') }}" alt="Preview Foto" class="img-fluid rounded-3" style="max-height: 220px; width: 100%; object-fit: cover;">
                                </div>
                                <input type="file" id="imageInput" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror">
                                <div class="form-text">Format: JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</div>
                                @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                            <button type="submit" class="btn btn-ash-navy px-4">
                                <i class="bi bi-save me-1"></i>Simpan Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
