@extends('layouts.admin')

@section('title', 'Edit Koleksi Fashion | Admin')
@section('page_title', 'Edit Data Koleksi Fashion')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Form Edit Item: {{ $fashion->nama_item }}</h6>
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

        <form action="{{ route('fashion.update', $fashion->id_fashion) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="id_fashion" class="form-label fw-semibold">ID Fashion <span class="text-danger">*</span></label>
                    <input type="text" name="id_fashion" id="id_fashion" class="form-control @error('id_fashion') is-invalid @enderror" value="{{ old('id_fashion', $fashion->id_fashion) }}" required>
                    @error('id_fashion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="brand" class="form-label fw-semibold">Brand <span class="text-danger">*</span></label>
                    <input type="text" name="brand" id="brand" class="form-control @error('brand') is-invalid @enderror" value="{{ old('brand', $fashion->brand) }}" required>
                    @error('brand') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label for="nama_item" class="form-label fw-semibold">Nama Item <span class="text-danger">*</span></label>
                    <input type="text" name="nama_item" id="nama_item" class="form-control @error('nama_item') is-invalid @enderror" value="{{ old('nama_item', $fashion->nama_item) }}" required>
                    @error('nama_item') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="ukuran" class="form-label fw-semibold">Ukuran <span class="text-danger">*</span></label>
                    <input type="text" name="ukuran" id="ukuran" class="form-control @error('ukuran') is-invalid @enderror" value="{{ old('ukuran', $fashion->ukuran) }}" required>
                    @error('ukuran') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label for="warna" class="form-label fw-semibold">Warna <span class="text-danger">*</span></label>
                    <input type="text" name="warna" id="warna" class="form-control @error('warna') is-invalid @enderror" value="{{ old('warna', $fashion->warna) }}" required>
                    @error('warna') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-12">
                    <label for="gambar" class="form-label fw-semibold">Ganti Gambar Produk (Opsional)</label>
                    <div class="mb-2">
                        @if(str_starts_with($fashion->gambar, 'dummy/'))
                            <img src="https://placehold.co/120x120/e9ecef/1b4332?text={{ urlencode($fashion->id_fashion) }}" class="rounded border" width="100" alt="Current">
                        @else
                            <img src="{{ asset('storage/' . $fashion->gambar) }}" class="rounded border" width="100" alt="Current">
                        @endif
                    </div>
                    <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
                    <div class="form-text">Kosongkan jika tidak ingin mengubah gambar. Maksimal 2MB.</div>
                    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mt-4 pt-3 border-top d-flex gap-2">
                <button type="submit" class="btn btn-warning fw-semibold px-4">
                    <i class="bi bi-save me-1"></i> Update Data
                </button>
                <a href="{{ route('fashion.index') }}" class="btn btn-light border">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
