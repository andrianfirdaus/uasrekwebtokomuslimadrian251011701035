@'
@extends('layouts.admin')

@section('title', 'Kelola Koleksi Fashion')
@section('page-title', 'Manajemen Koleksi Fashion')

@section('content')
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold mb-0">Data Koleksi Fashion</h5>
            <small class="text-muted">Total {{ $fashions->count() }} item terdaftar</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('fashion.exportPdf') }}" class="btn btn-outline-danger btn-sm px-3 py-2 rounded-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
            <a href="{{ route('fashion.create') }}" class="btn btn-forest btn-sm px-3 py-2 rounded-3">
                <i class="bi bi-plus-circle-fill me-1"></i> Tambah Data
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="fashionTable" class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th width="12%">Gambar</th>
                        <th width="12%">ID Fashion</th>
                        <th>Nama Item</th>
                        <th>Brand</th>
                        <th>Warna</th>
                        <th>Ukuran</th>
                        <th width="18%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fashions as $index =>$item)
                        @php
                            $imgUrl = str_starts_with($item->gambar, 'dummy/')
                                ? 'https://placehold.co/120x150/e9ecef/1b4332?text=' . urlencode($item->id_fashion)
                                : asset('storage/' . $item->gambar);
                        @endphp
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <img src="{{ $imgUrl }}" alt="{{ $item->nama_item }}" class="rounded-3 border" style="width: 60px; height: 75px; object-fit: cover;">
                            </td>
                            <td><span class="badge bg-dark">{{ $item->id_fashion }}</span></td>
                            <td class="fw-semibold">{{ $item->nama_item }}</td>
                            <td>{{ $item->brand }}</td>
                            <td>{{ $item->warna }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $item->ukuran }}</span></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="{{ route('fashion.show', $item->id_fashion) }}" class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('fashion.edit', $item->id_fashion) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('fashion.destroy', $item->id_fashion) }}" method="POST" class="d-inline form-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {$('#fashionTable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/id.json'
            }
        });

        $('.form-delete').on('submit', function(e) {
            e.preventDefault();
            if (confirm('Yakin ingin menghapus data koleksi fashion ini?')) {
                this.submit();
            }
        });
    });
</script>
@endpush
'@ | Set-Content -Encoding UTF8 resources\views\backend\fashion\index.blade.php