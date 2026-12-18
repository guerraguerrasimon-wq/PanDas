<?php
$pg = trim($__env->yieldContent('page'));
$items = [
    ['dashboard',     'Resumen',        'chart', route('admin.dashboard')],
    ['productos',     'Productos',      'bread', route('admin.productos.index')],
    ['inventario',    'Inventario',     'box',   route('admin.inventario.index')],
    ['pedidos',       'Pedidos',        'bag',   route('admin.pedidos.index')],
    ['reservaciones', 'Reservaciones',  'calendar', route('admin.reservaciones.index')],
    ['mesas',         'Mesas',          'table', route('admin.mesas.index')],
    ['cupones',       'Cupones',        'ticket', route('admin.cupones.index')],
    ['ventas',        'Ventas',         'cash',  route('admin.ventas.index')],
    ['egresos',       'Egresos',        'receipt', route('admin.egresos.index')],
];
?>
<aside class="side" aria-label="Menú de administración">
<div class="brand">DAS <small>ADMINISTRACIÓN</small></div>
<?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$key, $label, $icon, $url]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a class="s-i <?php echo e($pg === $key ? 'on' : ''); ?>" href="<?php echo e($url); ?>" <?php if($pg === $key): ?> aria-current="page" <?php endif; ?>><?php echo $__env->make('components.Icono', ['n' => $icon], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php echo e($label); ?></a>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<div class="spacer"></div>
<div class="who"><?php echo e(auth()->user()->nombres); ?> <?php echo e(auth()->user()->apellidos); ?></div>
<form action="<?php echo e(route('logout')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <button class="btn btn-block" style="background:rgba(255,255,255,.09)" type="submit"><?php echo $__env->make('components.Icono', ['n' => 'logout'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Cerrar sesión</button>
</form>
</aside>
<?php /**PATH C:\Users\simon\PanDas_V2\resources\views/components/NavbarAdministrador.blade.php ENDPATH**/ ?>