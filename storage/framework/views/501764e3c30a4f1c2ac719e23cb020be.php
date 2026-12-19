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
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/client/_DashboardCliente.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/components/Tarjetas.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/components/_Modales.css')); ?>">
  <?php ($clientPage = trim($__env->yieldContent('page'))); ?>
  <?php ($clientStyles = [
    'catalog' => '_CatalogoCliente.css',
    'cart' => '_CarritoCliente.css',
    'favorites' => '_FavoritosCliente.css',
    'offers' => '_OfertasCliente.css',
    'account' => '_CuentaCliente.css',
    'wallet' => '_CuentaCliente.css',
    'orders' => '_PedidosCliente.css',
    'reservations' => '_ReservacionesCliente.css',
  ]); ?>
  <?php if(isset($clientStyles[$clientPage])): ?>
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/client/'.$clientStyles[$clientPage])); ?>">
  <?php endif; ?>
  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="app" data-area="client" data-page="<?php echo $__env->yieldContent('page'); ?>">
  <?php echo $__env->make('components.Notificacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <?php echo $__env->make('components.NavbarCliente', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

  <main class="wrap page">
    <?php echo $__env->yieldContent('content'); ?>
  </main>

  <?php if($clientPage === 'reservations' && ($reservationsEnabled ?? false)): ?>
    <?php echo $__env->make('components.ModalReservacion', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
  <?php endif; ?>

  <?php ($clientScripts = [
    'account' => '_CuentaCliente.js',
    'cart' => '_CarritoCliente.js',
    'favorites' => '_FavoritosCliente.js',
    'home' => 'DashboardClienteCarousel.js',
    'offers' => 'OfertasCliente.js',
  ]); ?>
  <?php if(isset($clientScripts[$clientPage]) && file_exists(public_path('assets/js/Client/'.$clientScripts[$clientPage]))): ?>
    <script src="<?php echo e(asset('assets/js/Client/'.$clientScripts[$clientPage])); ?>" defer></script>
  <?php endif; ?>
  <?php if($clientPage === 'reservations' && ($reservationsEnabled ?? false)): ?>
    <script src="<?php echo e(asset('assets/js/components/_Modales.js')); ?>" defer></script>
    <script src="<?php echo e(asset('assets/js/Client/_ReservacionesCliente.js')); ?>" defer></script>
  <?php endif; ?>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views/layouts/LayoutCliente.blade.php ENDPATH**/ ?>