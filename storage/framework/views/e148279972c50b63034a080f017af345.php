

<?php $__env->startSection('title', 'Egresos'); ?>
<?php $__env->startSection('subtitle', 'Gastos del negocio. Las compras a proveedores se suman automáticamente.'); ?>
<?php $__env->startSection('page', 'egresos'); ?>

<?php $__env->startSection('content'); ?>
  <div class="stats" style="grid-template-columns:repeat(3,1fr)">
    <div class="stat"><span>Gastos del mes</span><strong><?php echo e($gastosMes === null ? 'No disponible' : '$'.number_format($gastosMes, 0, ',', '.')); ?></strong></div>
    <div class="stat"><span>Compras del mes</span><strong><?php echo e($comprasMes === null ? 'No disponible' : '$'.number_format($comprasMes, 0, ',', '.')); ?></strong></div>
    <div class="stat"><span>Total egresos</span><strong><?php echo e($gastosMes === null || $comprasMes === null ? 'No disponible' : '$'.number_format($gastosMes + $comprasMes, 0, ',', '.')); ?></strong></div>
  </div>

  <details class="card form-card">
    <summary><?php echo $__env->make('components.Icono', ['n' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Registrar egreso</summary>
    <form class="body" action="<?php echo e(route('admin.egresos.store')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="field"><label>Concepto</label><input class="input" name="concepto" required maxlength="140"></div>
      <div class="field"><label>Categoría</label><select class="input" name="categoria"><?php $__currentLoopData = ['Nómina', 'Servicios', 'Arriendo', 'Mantenimiento', 'Impuestos', 'Otros']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($c); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
      <div class="field"><label>Monto</label><input class="input" type="number" name="monto" min="1" step="50" required></div>
      <div class="field"><label>Fecha</label><input class="input" type="date" name="fecha" value="<?php echo e(now()->toDateString()); ?>" required></div>
      <div class="field"><label>&nbsp;</label><button class="btn" type="submit">Guardar egreso</button></div>
    </form>
  </details>

  <?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['Fecha', 'Concepto', 'Categoría', 'Monto', ''],
    'filas' => $egresos->map(fn ($e) => [$e->fecha->format('d/m/Y'), e($e->concepto), '<span class="tag">'.e($e->categoria).'</span>', '$'.number_format($e->monto, 0, ',', '.'),
      '<form method="POST" action="'.route('admin.egresos.destroy', $e).'" onsubmit="return confirm(\'¿Eliminar este egreso?\')">'.csrf_field().method_field('DELETE').'<button class="btn btn-danger mini" type="submit">Eliminar</button></form>'])->all(),
    'vacio' => 'Aún no hay egresos registrados.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\pages\EgresosAdministrador.blade.php ENDPATH**/ ?>