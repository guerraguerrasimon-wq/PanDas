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
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/variables.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/global.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/components/_Modales.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/admin/_DashboardAdministrador.css')); ?>">
  <?php $__currentLoopData = [
    '_ProductosAdministrador.css', '_InventarioAdministrador.css', '_PedidosAdministrador.css',
    '_ReservacionesAdministrador.css', '_MesasAdministrador.css', '_CuponesAdministrador.css',
    '_VentasAdministrador.css', '_EgresosAdministrador.css',
  ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $style): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/admin/'.$style)); ?>">
  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="admin" data-area="admin" data-page="<?php echo $__env->yieldContent('page'); ?>">
  <?php echo $__env->make('components.Notificacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <div class="side-overlay" aria-hidden="true"></div>
  <div class="admin-shell">
    <header class="admin-topbar">
      <button class="admin-menu-btn" type="button" aria-label="Abrir menú" aria-expanded="false"><?php echo $__env->make('components.Icono', ['n' => 'menu'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></button>
      <span class="brand-mini">DAS · ADMINISTRACIÓN</span>
    </header>
    <?php echo $__env->make('components.NavbarAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main class="admin-main">
      <h1 class="page-title"><?php echo $__env->yieldContent('title'); ?></h1>
      <p class="page-sub"><?php echo $__env->yieldContent('subtitle'); ?></p>
      <?php echo $__env->yieldContent('content'); ?>
    </main>
  </div>
  <script src="<?php echo e(asset('assets/js/admin/_DashboardAdministrador.js')); ?>" defer></script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views\layouts\LayoutAdministrador.blade.php ENDPATH**/ ?>