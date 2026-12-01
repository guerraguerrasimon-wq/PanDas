<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <meta name="theme-color" content="#f5f4ee">
  <title><?php echo $__env->yieldContent('title', 'DAS Panadería'); ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/variables.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/global.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/components/Tarjetas.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/components/_Modales.css')); ?>">
  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body data-area="client" data-page="<?php echo $__env->yieldContent('page'); ?>">
  <?php echo $__env->make('components.Notificacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <main class="wrap page">
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <?php echo $__env->make('components.NavbarCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php echo $__env->make('components.ModalReservacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <script src="<?php echo e(asset('assets/js/functionality/ui.js')); ?>" defer></script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views/layouts/LayoutCliente.blade.php ENDPATH**/ ?>