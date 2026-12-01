<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="theme-color" content="#f4f3ec">
  <title><?php echo $__env->yieldContent('title', 'DAS Panadería'); ?></title>
  <script>document.documentElement.classList.add("js")</script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/variables.css')); ?>">
  <link rel="stylesheet" href="<?php echo e(asset('assets/css/global.css')); ?>">
  <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body class="auth-body" data-area="presentation" data-page="<?php echo $__env->yieldContent('page'); ?>">
  <?php echo $__env->yieldContent('content'); ?>
  <script src="<?php echo e(asset('assets/js/global.js')); ?>" defer></script>
  <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views\layouts\LayoutAutenticacion.blade.php ENDPATH**/ ?>