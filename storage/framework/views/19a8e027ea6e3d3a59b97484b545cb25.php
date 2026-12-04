<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?> - PPLG SMKN 4 Tasikmalaya</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
</head>
<body>
    <nav>
        <img src="<?php echo e(asset('images/logo.png')); ?>" alt="Logo" class="logo">
        <div class="menu">
            <a href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('guru')); ?>">Data Guru</a>
            <a href="<?php echo e(route('about')); ?>">About</a>
        </div>
    </nav>

    <?php echo $__env->yieldContent('content'); ?>
</body>
</html><?php /**PATH /home/rps1/asas_rahma_xipplg1_kkrpl/resources/views/layouts/app.blade.php ENDPATH**/ ?>