

<?php $__env->startSection('title', 'Ventas'); ?>
<?php $__env->startSection('subtitle', 'Ventas confirmadas del punto de venta en los últimos 30 días.'); ?>
<?php $__env->startSection('page', 'ventas'); ?>

<?php $__env->startSection('content'); ?>
  <div class="stats" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat"><span>Vendido (30 días)</span><strong><?php echo e($total30 === null ? 'No disponible' : '$'.number_format($total30, 0, ',', '.')); ?></strong></div>
    <div class="stat"><span>Ventas confirmadas</span><strong><?php echo e($numVentas === null ? 'No disponible' : $numVentas); ?></strong></div>
    <div class="stat"><span>Ticket promedio</span><strong><?php echo e($numVentas === null ? 'No disponible' : '$'.number_format($numVentas ? $total30 / $numVentas : 0, 0, ',', '.')); ?></strong></div>
  </div>

  <div class="cols">
    <section>
      <div class="section-head"><h2 style="font-size:22px">Más vendidos</h2></div>
      <?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['Producto', 'Unidades', 'Valor'],
        'filas' => $topProductos->map(fn ($p) => [e($p->producto), rtrim(rtrim(number_format($p->unidades, 3, '.', ''), '0'), '.'), '$'.number_format($p->valor, 0, ',', '.')])->all(),
        'vacio' => 'Aún no hay ventas registradas.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
    <section>
      <div class="section-head"><h2 style="font-size:22px">Por medio de pago</h2></div>
      <?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['Medio', 'Ventas', 'Valor'],
        'filas' => $porMedio->map(fn ($m) => [e($m->medio_pago), $m->ventas, '$'.number_format($m->valor, 0, ',', '.')])->all(),
        'vacio' => 'Sin pagos registrados.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\pages\VentasAdministrador.blade.php ENDPATH**/ ?>