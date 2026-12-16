@extends('layouts.admin')

@section('title', 'Tambah Koleksi Fashion | Admin')
@section('page_title', 'Tambah Data Koleksi Fashion')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Form Tambah Item Fashion</h6>
        <a href="{{ route('fashion.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Terjadi kesalahan input:</strong>
                <ul class="mb-0 mt-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('fashion.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="id_fashion" class="form-label fw-semibold">ID Fashion <span class="text-danger">*</span></label>
                    <input type="text" name="id_fashion" id="id_fashion" class="form-control @error('id_fashion') is-invalid @enderror" value="{{ old('id_fashion', $suggestedId) }}" required>
                    @error('id_fashion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="brand" class="form-label fw-semibold">Brand <span class="text-danger">*</span></label>
                    <input type="text" name="brand" id="brand" class="form-control @error('brand') is-invalid @enderror" value="{{ old('brand') }}" placeholder="Contoh: Duha Muslimwear" required>
                    @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label for="nama_item" class="form-label fw-semibold">Nama Item <span class="text-danger">*</span></label>
                    <input type="text" name="nama_item" id="nama_item" class="form-control @error('nama_item') is-invalid @enderror" value="{{ old('nama_item') }}" placeholder="Contoh: Sahb Cloud Weave Long Sleeve Shirt" required>
                    @error('nama_item') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="ukuran" class="form-label fw-semibold">Ukuran <span class="text-danger">*</span></label>
                    <input type="text" name="ukuran" id="ukuran" class="form-control @error('ukuran') is-invalid @enderror" value="{{ old('ukuran') }}" placeholder="Contoh: S, M, L, XL" required>
                    @error('ukuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="warna" class="form-label fw-semibold">Warna <span class="text-danger">*</span></label>
                    <input type="text" name="warna" id="warna" class="form-control @error('warna') is-invalid @enderror" value="{{ old('warna') }}" placeholder="Contoh: Hitam, Sage Green, Krem" required>
                    @error('warna') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label for="gambar" class="form-label fw-semibold">Gambar Produk <span class="text-danger">*</span></label>
                    <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*" required>
                    <div class="form-text">Format: JPG, PNG, WEBP. Maksimal ukuran 2MB.</div>
                    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-success px-4" style="background-color: #1b4332;">
                    <i class="bi bi-save me-1"></i> Simpan Data
                </button>
                <a href="{{ route('fashion.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
