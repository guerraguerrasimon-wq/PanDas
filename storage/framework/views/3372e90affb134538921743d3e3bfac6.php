<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f5f4ee">
  <title><?php echo $__env->yieldContent('title', 'DAS Panadería'); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/variables.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/global.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/presentation/InicioPresentacion.css')); ?>">
  <?php if(trim($__env->yieldContent('page')) === 'catalogo'): ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/presentation/CatalogoPresentacion.css')); ?>">
  <?php endif; ?>
  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="p-body" data-area="presentation" data-page="<?php echo $__env->yieldContent('page'); ?>">
  <div class="p-wrap">
    <?php echo $__env->make('components.NavbarPresentacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php if(session('ok')): ?><div class="p-flash"><?php echo e(session('ok')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="p-flash err"><?php echo e($errors->first()); ?></div><?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <?php echo $__env->make('components.FooterPresentacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  </div>
  <script src="<?php echo e(asset('assets/js/global.js')); ?>" defer></script>
  <script src="<?php echo e(asset('assets/js/components/navbar.js')); ?>" defer></script>
  <?php if(trim($__env->yieldContent('page')) === 'catalogo'): ?>
    <script src="<?php echo e(asset('assets/js/presentation/CatalogoPresentacion.js')); ?>" defer></script>
  <?php else: ?>
    <script src="<?php echo e(asset('assets/js/presentation/InicioPresentacion.js')); ?>" defer></script>
  <?php endif; ?>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views\layouts\LayoutPresentacion.blade.php ENDPATH**/ ?>