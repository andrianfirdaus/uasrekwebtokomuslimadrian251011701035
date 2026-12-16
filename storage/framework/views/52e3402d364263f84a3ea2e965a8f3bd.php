@'


<?php $__env->startSection('title', 'Kelola Koleksi Fashion'); ?>
<?php $__env->startSection('page-title', 'Manajemen Koleksi Fashion'); ?>

<?php $__env->startSection('content'); ?>
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold mb-0">Data Koleksi Fashion</h5>
            <small class="text-muted">Total <?php echo e($fashions->count()); ?> item terdaftar</small>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('fashion.exportPdf')); ?>" class="btn btn-outline-danger btn-sm px-3 py-2 rounded-3">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Export PDF
            </a>
            <a href="<?php echo e(route('fashion.create')); ?>" class="btn btn-forest btn-sm px-3 py-2 rounded-3">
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
                    <?php $__currentLoopData = $fashions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index =>$item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $imgUrl = str_starts_with($item->gambar, 'dummy/')
                                ? 'https://placehold.co/120x150/e9ecef/1b4332?text=' . urlencode($item->id_fashion)
                                : asset('storage/' . $item->gambar);
                        ?>
                        <tr>
                            <td><?php echo e($index + 1); ?></td>
                            <td>
                                <img src="<?php echo e($imgUrl); ?>" alt="<?php echo e($item->nama_item); ?>" class="rounded-3 border" style="width: 60px; height: 75px; object-fit: cover;">
                            </td>
                            <td><span class="badge bg-dark"><?php echo e($item->id_fashion); ?></span></td>
                            <td class="fw-semibold"><?php echo e($item->nama_item); ?></td>
                            <td><?php echo e($item->brand); ?></td>
                            <td><?php echo e($item->warna); ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo e($item->ukuran); ?></span></td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route('fashion.show', $item->id_fashion)); ?>" class="btn btn-sm btn-outline-info" title="Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('fashion.edit', $item->id_fashion)); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="<?php echo e(route('fashion.destroy', $item->id_fashion)); ?>" method="POST" class="d-inline form-delete">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
'@ | Set-Content -Encoding UTF8 resources\views\backend\fashion\index.blade.php
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\uasrekwebadrianfirdaus_251011701035\resources\views/backend/fashion/index.blade.php ENDPATH**/ ?>