

<?php $__env->startSection('title', 'Inventario'); ?>
<?php $__env->startSection('subtitle', 'Existencias de productos y materias primas. Cada ajuste queda registrado como movimiento.'); ?>
<?php $__env->startSection('page', 'inventario'); ?>

<?php $__env->startSection('content'); ?>
  <details class="card form-card">
    <summary><?php echo $__env->make('components.Icono', ['n' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Registrar ajuste</summary>
    <form class="body" action="<?php echo e(route('admin.inventario.ajuste')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="field"><label>Ítem</label>
        <select class="input" name="item" required>
          <optgroup label="Productos"><?php $__currentLoopData = $productos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="P-<?php echo e($p->id); ?>"><?php echo e($p->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></optgroup>
          <optgroup label="Materias primas"><?php $__currentLoopData = $materias; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="M-<?php echo e($m->id); ?>"><?php echo e($m->nombre); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></optgroup>
        </select></div>
      <div class="field"><label>Movimiento</label><select class="input" name="tipo"><option value="ENTRADA">Entrada</option><option value="SALIDA">Salida</option></select></div>
      <div class="field"><label>Cantidad</label><input class="input" type="number" name="cantidad" min="0.001" step="0.001" required></div>
      <div class="field wide"><label>Motivo (opcional)</label><input class="input" name="observaciones" maxlength="255" placeholder="Conteo físico, merma, etc."></div>
      <div class="wide"><button class="btn" type="submit">Registrar</button></div>
    </form>
  </details>

  <?php
    $filas = $existencias->map(function ($e) {
      $bajo = $e->stock_minimo > 0 && $e->stock_actual <= $e->stock_minimo;
      $n = fn ($v) => rtrim(rtrim(number_format($v, 3, '.', ''), '0'), '.');
      return [e($e->nombre), $e->tipo_item === 'PRODUCTO' ? 'Producto' : 'Materia prima', $n($e->stock_actual).' '.e($e->unidad), $n($e->stock_minimo), $bajo ? '<span class="tag warn">Stock bajo</span>' : '<span class="tag ok">En orden</span>'];
    })->all();
  ?>
  <?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['Ítem', 'Tipo', 'Existencias', 'Mínimo', 'Estado'], 'filas' => $filas], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\pages\InventarioAdministrador.blade.php ENDPATH**/ ?>