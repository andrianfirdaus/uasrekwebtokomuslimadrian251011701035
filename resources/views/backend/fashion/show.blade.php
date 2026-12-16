@extends('layouts.admin')

@section('title', 'Detail Koleksi Fashion | Admin')
@section('page_title', 'Detail Data Koleksi Fashion')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold">Detail Item: {{ $fashion->id_fashion }}</h6>
        <a href="{{ route('fashion.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-4 text-center">
                @if(str_starts_with($fashion->gambar, 'dummy/'))
                    <img src="https://placehold.co/400x450/e9ecef/1b4332?text={{ urlencode($fashion->nama_item) }}" class="img-fluid rounded-3 border shadow-sm" alt="{{ $fashion->nama_item }}">
                @else
                    <img src="{{ asset('storage/' . $fashion->gambar) }}" class="img-fluid rounded-3 border shadow-sm" alt="{{ $fashion->nama_item }}">
                @endif
            </div>
            <div class="col-md-8">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%" class="bg-light">ID Fashion</th>
                        <td class="fw-bold">{{ $fashion->id_fashion }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Nama Item</th>
                        <td>{{ $fashion->nama_item }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Brand</th>
                        <td>{{ $fashion->brand }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Ukuran</th>
                        <td><span class="badge bg-secondary">{{ $fashion->ukuran }}</span></td>
                    </tr>
                    <tr>
                        <th class="bg-light">Warna</th>
                        <td>{{ $fashion->warna }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light">Dibuat Pada</th>
                        <td>{{ $fashion->created_at?->format('d M Y, H:i') }}</td>
                    </tr>
                </table>
                <div class="mt-3">
                    <a href="{{ route('fashion.edit', $fashion->id_fashion) }}" class="btn btn-warning">
                        <i class="bi bi-pencil-square me-1"></i> Edit Data
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
