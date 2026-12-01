<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#232620">
  <title><?php echo $__env->yieldContent('title', 'Administración'); ?> · DAS</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/functionality/ui.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/functionality/admin.css')); ?>">
  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="admin" data-area="admin" data-page="<?php echo $__env->yieldContent('page'); ?>">
  <?php echo $__env->make('components.Notificacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="admin-shell">
    <?php echo $__env->make('components.NavbarAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="admin-main">
      <h1 class="page-title"><?php echo $__env->yieldContent('title'); ?></h1>
      <p class="page-sub"><?php echo $__env->yieldContent('subtitle'); ?></p>
      <?php echo $__env->yieldContent('content'); ?>
    </main>
  </div>
  <script src="<?php echo e(asset('assets/js/functionality/ui.js')); ?>" defer></script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views\layouts\LayoutAdministrador.blade.php ENDPATH**/ ?>