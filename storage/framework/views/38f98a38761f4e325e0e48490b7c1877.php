<?php
$pg = trim($__env->yieldContent('page'));
$items = [
    ['home',         'Inicio',        'home',     route('home')],
    ['reservations', 'Reservaciones', 'calendar', route('reservations.index')],
    ['offers',       'Ofertas',       'ticket',   route('offers.index')],
    ['favorites',    'Favoritos',     'heart',    route('favorites.index')],
    ['account',      'Cuenta',        'user',     route('account.show')],
];
?>
<nav class="float-nav" aria-label="Navegación principal">
<?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $icon, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a class="nav-i <?php echo e($pg === $key ? 'on' : ''); ?>" href="<?php echo e($url); ?>" aria-label="<?php echo e($label); ?>" <?php if($pg === $key): ?> aria-current="page" <?php endif; ?>>
    <?php echo $__env->make('components.Icono', ['n' => $icon], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><span><?php echo e($label); ?></span>
    </a>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</nav>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views/components/NavbarCliente.blade.php ENDPATH**/ ?>