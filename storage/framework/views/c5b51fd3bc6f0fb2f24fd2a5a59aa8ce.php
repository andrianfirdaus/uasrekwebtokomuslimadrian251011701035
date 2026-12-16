@'


<?php $__env->startSection('title', 'Katalog Koleksi Fashion | ModestWear'); ?>

<?php $__env->startPush('styles'); ?>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
<style>
    .top-announcement {
        background-color: #1b4332;
        color: #ffffff;
        font-size: 0.8rem;
        letter-spacing: 1.5px;
        padding: 8px 0;
    }
    .hero-banner {
        background: linear-gradient(120deg, #1b4332 0%, #2d6a4f 100%);
        color: white;
        border-radius: 14px;
        padding: 3.5rem 2.5rem;
    }
    .fashion-card {
        border: none;
        border-radius: 0;
        background: transparent;
        cursor: pointer;
        transition: opacity 0.25s ease;
    }
    .fashion-card:hover {
        opacity: 0.9;
    }
    .fashion-img-wrapper {
        height: 330px;
        background-color: #f1f3f5;
        overflow: hidden;
        position: relative;
    }
    .fashion-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .fashion-card:hover .fashion-img-wrapper img {
        transform: scale(1.03);
    }
    .badge-brand {
        position: absolute;
        top: 12px;
        left: 12px;
        background-color: #1b4332;
        color: #fff;
        font-weight: 600;
        font-size: 0.72rem;
        padding: 4px 10px;
        letter-spacing: 0.5px;
        z-index: 2;
    }
    .split-modal-content {
        border: none;
        border-radius: 0;
        overflow: hidden;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.35);
    }
    .split-modal-img-col {
        background-color: #f3f4f6;
        min-height: 440px;
    }
    .split-modal-img-col img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .split-modal-body {
        padding: 2.5rem 2.75rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        background-color: #ffffff;
        min-height: 440px;
    }
    .split-close-btn {
        position: absolute;
        top: 1.4rem;
        right: 1.5rem;
        background: none;
        border: none;
        font-size: 1.75rem;
        line-height: 1;
        color: #6b7280;
        cursor: pointer;
        padding: 0;
        transition: color 0.2s;
    }
    .split-close-btn:hover {
        color: #111827;
    }
    .modal-editorial-title {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 1.95rem;
        font-weight: 600;
        color: #111827;
        line-height: 1.25;
    }
    .modal-footer-highlight {
        font-family: 'Playfair Display', Georgia, serif;
        font-size: 1.45rem;
        font-weight: 700;
        color: #1b4332;
    }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="top-announcement text-center fw-semibold">
    KOLEKSI FASHION TERBARU &bull; REKAYASA WEB SI UNPAM
</div>

<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
    <div class="container">
        <a class="navbar-brand navbar-brand-custom fs-4" href="<?php echo e(route('home')); ?>">
            <i class="bi bi-bag-heart-fill me-2"></i>MODEST<span class="fw-normal">WEAR</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarPublik">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarPublik">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link active fw-semibold" href="<?php echo e(route('home')); ?>">Katalog Utama</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#katalog">Koleksi Terbaru</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('fashion.index')); ?>" class="btn btn-forest btn-sm px-3 py-2">
                        DASHBOARD
                    </a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="btn btn-outline-dark btn-sm px-3 py-2">
                        LOGIN ADMIN
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div class="container my-4">
    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="hero-banner mb-5 shadow-sm">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge bg-warning text-dark mb-2 px-3 py-2 fw-bold">NEW SEASON COLLECTION</span>
                <h1 class="display-5 fw-bold mb-3">Tampil Elegan & Nyaman Setiap Hari</h1>
                <p class="lead mb-4 opacity-75">Klik pada setiap item koleksi untuk melihat detail ukuran, warna, dan brand pilihan.</p>
                <a href="#katalog" class="btn btn-light text-dark fw-semibold px-4 py-2">
                    Jelajahi Koleksi <i class="bi bi-arrow-down-short"></i>
                </a>
            </div>
        </div>
    </div>

    <div id="katalog" class="card border-0 shadow-sm p-3 mb-4">
        <form action="<?php echo e(route('home')); ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-md-6">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama item, warna, ukuran, atau brand..." value="<?php echo e(request('search')); ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="brand" class="form-select">
                    <option value="">-- Semua Brand --</option>
                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($b); ?>" <?php echo e(request('brand') == $b ? 'selected' : ''); ?>><?php echo e($b); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-forest">Filter</button>
            </div>
        </form>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">Daftar Koleksi Fashion</h4>
        <span class="text-muted small">Menampilkan <?php echo e($fashions->count()); ?> item</span>
    </div>

    <div class="row g-4 mb-5">
        <?php $__empty_1 = true; $__currentLoopData = $fashions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <?php
                $imgUrl = str_starts_with($item->gambar, 'dummy/')
                    ? 'https://placehold.co/400x500/e9ecef/1b4332?text=' . urlencode($item->nama_item)
                    : asset('storage/' . $item->gambar);
            ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card fashion-card h-100 btn-detail-item"
                     data-bs-toggle="modal"
                     data-bs-target="#detailFashionModal"
                     data-id="<?php echo e($item->id_fashion); ?>"
                     data-nama="<?php echo e($item->nama_item); ?>"
                     data-brand="<?php echo e($item->brand); ?>"
                     data-warna="<?php echo e($item->warna); ?>"
                     data-ukuran="<?php echo e($item->ukuran); ?>"
                     data-gambar="<?php echo e($imgUrl); ?>">
                    <div class="fashion-img-wrapper mb-3">
                        <span class="badge-brand"><?php echo e($item->brand); ?></span>
                        <img src="<?php echo e($imgUrl); ?>" alt="<?php echo e($item->nama_item); ?>">
                    </div>
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <h6 class="fw-bold text-uppercase mb-1" style="font-size: 0.9rem; letter-spacing: 0.3px;">
                                <?php echo e($item->nama_item); ?>

                            </h6>
                            <small class="text-muted d-block"><?php echo e($item->warna); ?></small>
                        </div>
                        <span class="fw-semibold text-nowrap" style="color: #1b4332; font-size: 0.88rem;">
                            <?php echo e($item->id_fashion); ?>

                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-12">
                <div class="text-center py-5 bg-white shadow-sm">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <h5 class="mt-3 fw-bold">Belum Ada Koleksi Fashion</h5>
                    <p class="text-muted">Silakan login sebagai admin untuk menambahkan data koleksi fashion.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modal Detail Produk Split-Screen 50:50 -->
<div class="modal fade" id="detailFashionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content split-modal-content">
            <div class="row g-0">
                <div class="col-md-6 split-modal-img-col">
                    <img id="modalGambar" src="" alt="Preview Produk">
                </div>
                <div class="col-md-6">
                    <div class="split-modal-body">
                        <button type="button" class="split-close-btn" data-bs-dismiss="modal" aria-label="Close">&times;</button>
                        <div class="pt-3">
                            <p id="modalBrand" class="text-muted mb-2" style="font-size: 0.95rem;"></p>
                            <h3 id="modalNama" class="modal-editorial-title mb-3"></h3>
                            <p class="text-secondary mb-1" style="font-size: 0.98rem;">
                                Warna: <span id="modalWarna" class="text-dark fw-medium"></span>
                            </p>
                            <p class="text-secondary mb-0" style="font-size: 0.98rem;">
                                Ukuran: <span id="modalUkuran" class="text-dark fw-medium"></span>
                            </p>
                        </div>
                        <div class="pt-4">
                            <div id="modalId" class="modal-footer-highlight"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="bg-white border-top py-4 mt-auto">
    <div class="container text-center text-muted small">
        &copy; 2026 UAS Praktikum Rekayasa Web - Program Studi Sistem Informasi S-1 Universitas Pamulang.
    </div>
</footer>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    $(document).ready(function() {
        $('.btn-detail-item').on('click', function() {
            $('#modalId').text($(this).data('id'));
            $('#modalNama').text($(this).data('nama'));
            $('#modalBrand').text($(this).data('brand'));
            $('#modalWarna').text($(this).data('warna'));
            $('#modalUkuran').text($(this).data('ukuran'));
            $('#modalGambar').attr('src', $(this).data('gambar'));
        });
    });
</script>
<?php $__env->stopPush(); ?>
'@ | Set-Content -Encoding UTF8 resources\views\frontend\home.blade.php

php artisan view:clear
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\uasrekwebadrianfirdaus_251011701035\resources\views/frontend/home.blade.php ENDPATH**/ ?>