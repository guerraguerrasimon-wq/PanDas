

<?php $__env->startSection('title', 'Resumen'); ?>
<?php $__env->startSection('subtitle', 'Cómo va el día en DAS.'); ?>
<?php $__env->startSection('page', 'dashboard'); ?>

<?php $__env->startSection('content'); ?>
  <div class="stats stats-4">
    <div class="stat"><span>Ingresos de hoy</span><strong><?php echo e($ingresosHoy === null ? 'No disponible' : '$'.number_format($ingresosHoy, 0, ',', '.')); ?></strong></div>
    <div class="stat"><span>Egresos del mes</span><strong><?php echo e($egresosMes === null ? 'No disponible' : '$'.number_format($egresosMes, 0, ',', '.')); ?></strong></div>
    <div class="stat"><span>Pedidos por atender</span><strong><?php echo e($pedidosPendientes === null ? 'No disponible' : $pedidosPendientes); ?></strong></div>
    <div class="stat"><span>Reservas de hoy</span><strong><?php echo e($reservasHoy === null ? 'No disponible' : $reservasHoy); ?></strong></div>
  </div>

  <div class="cols">
    <section>
      <div class="section-head"><h2 style="font-size:22px">Últimos pedidos</h2><a href="<?php echo e(route('admin.pedidos.index')); ?>">Ver todos</a></div>
      <?php echo $__env->make('admin.components.TablaAdmin', [
        'columnas' => ['#', 'Cliente', 'Estado', 'Total'],
        'filas' => $ultimosPedidos->map(fn ($o) => ['#'.$o->id, e($o->cliente), '<span class="tag">'.e($o->estado).'</span>', '$'.number_format($o->total, 0, ',', '.')])->all(),
        'vacio' => 'Todavía no hay pedidos.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
    <section>
      <div class="section-head"><h2 style="font-size:22px">Stock bajo</h2><a href="<?php echo e(route('admin.inventario.index')); ?>">Inventario</a></div>
      <?php echo $__env->make('admin.components.TablaAdmin', [
        'columnas' => ['Ítem', 'Actual', 'Mínimo'],
        'filas' => $alertas->map(fn ($a) => [e($a->nombre), '<span class="tag warn">'.rtrim(rtrim(number_format($a->stock_actual, 3, '.', ''), '0'), '.').' '.e($a->unidad).'</span>', rtrim(rtrim(number_format($a->stock_minimo, 3, '.', ''), '0'), '.')])->all(),
        'vacio' => 'Todo el inventario está en orden.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </section>
  </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\pages\DashboardAdministrador.blade.php ENDPATH**/ ?>