<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Koleksi Fashion - UAS Rekayasa Web'); ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php echo $__env->yieldPushContent('styles'); ?>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
            color: #1f2937;
        }
        .navbar-brand-custom {
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #1b4332 !important;
        }
        .btn-forest {
            background-color: #1b4332;
            color: #fff;
            border: none;
        }
        .btn-forest:hover {
            background-color: #143326;
            color: #fff;
        }
        .bg-forest {
            background-color: #1b4332;
        }
    </style>
</head>
<body>
    <?php echo $__env->yieldContent('content'); ?>

    <!-- jQuery & Bootstrap 5 JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\uasrekwebadrianfirdaus_251011701035\resources\views/layouts/app.blade.php ENDPATH**/ ?>