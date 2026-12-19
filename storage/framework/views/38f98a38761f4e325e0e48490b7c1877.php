<?php
$pg = trim($__env->yieldContent('page'));
$desktopItems = [
    ['home', 'Inicio', 'home', route('client.dashboard')],
    ['catalog', 'Catálogo', 'grid', route('panel.catalog')],
    ['orders', 'Pedidos', 'bag', route('orders.index')],
    ['reservations', 'Reservaciones', 'calendar', route('reservations.index')],
    ['offers', 'Ofertas', 'ticket', route('offers.index')],
    ['favorites', 'Favoritos', 'heart', route('favorites.index')],
    ['account', 'Cuenta', 'user', route('account.show')],
];
$items = [
    ['home',         'Inicio',        'home',     route('client.dashboard')],
    ['reservations', 'Reservaciones', 'calendar', route('reservations.index')],
    ['offers',       'Ofertas',       'ticket',   route('offers.index')],
    ['favorites',    'Favoritos',     'heart',    route('favorites.index')],
    ['account',      'Cuenta',        'user',     route('account.show')],
];
?>
<header class="app-header">
  <div class="wrap">
    <a class="app-logo" href="<?php echo e(route('client.dashboard')); ?>" aria-label="DAS Panadería, inicio cliente">DAS<small>PANADERÍA</small></a>
    <nav class="app-nav" aria-label="Navegación del cliente">
      <?php $__currentLoopData = $desktopItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $icon, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a class="<?php echo e($pg === $key ? 'on' : ''); ?>" href="<?php echo e($url); ?>" <?php if($pg === $key): ?> aria-current="page" <?php endif; ?>>
          <?php echo $__env->make('components.Icono', ['n' => $icon], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><span><?php echo e($label); ?></span>
        </a>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>
  </div>
</header>
<nav class="float-nav" aria-label="Navegación principal">
<?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $icon, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a class="nav-i <?php echo e($pg === $key ? 'on' : ''); ?>" href="<?php echo e($url); ?>" aria-label="<?php echo e($label); ?>" <?php if($pg === $key): ?> aria-current="page" <?php endif; ?>>
    <?php echo $__env->make('components.Icono', ['n' => $icon], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><span><?php echo e($label); ?></span>
    </a>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views/components/NavbarCliente.blade.php ENDPATH**/ ?>