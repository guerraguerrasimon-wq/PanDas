

<?php $__env->startSection('title', 'Cupones'); ?>
<?php $__env->startSection('subtitle', 'Descuentos que los clientes ven en Ofertas.'); ?>
<?php $__env->startSection('page', 'cupones'); ?>

<?php $__env->startSection('content'); ?>
  <details class="card form-card">
    <summary><?php echo $__env->make('components.Icono', ['n' => 'plus'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> Nuevo cupón</summary>
    <form class="body" action="<?php echo e(route('admin.cupones.store')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <div class="field"><label>Código</label><input class="input" name="codigo" placeholder="PAN10" required maxlength="30" style="text-transform:uppercase"></div>
      <div class="field"><label>Tipo</label><select class="input" name="tipo"><option value="PORCENTAJE">Porcentaje (%)</option><option value="VALOR">Valor fijo ($)</option></select></div>
      <div class="field"><label>Valor</label><input class="input" type="number" name="valor" min="1" step="any" required></div>
      <div class="field"><label>Desde</label><input class="input" type="date" name="vigente_desde" value="<?php echo e(now()->toDateString()); ?>" required></div>
      <div class="field"><label>Hasta</label><input class="input" type="date" name="vigente_hasta" value="<?php echo e(now()->addMonth()->toDateString()); ?>" required></div>
      <div class="field"><label>Descripción</label><input class="input" name="descripcion" placeholder="10% en tu primer pedido" required maxlength="160"></div>
      <div class="wide"><button class="btn" type="submit">Guardar cupón</button></div>
    </form>
  </details>

  <?php
    $filas = $cupones->map(function ($c) {
      $vig = now()->between($c->vigente_desde->startOfDay(), $c->vigente_hasta->endOfDay());
      $estado = !$c->activo ? '<span class="tag bad">Apagado</span>' : ($vig ? '<span class="tag ok">Vigente</span>' : '<span class="tag warn">Fuera de fecha</span>');
      $valor = $c->tipo === 'PORCENTAJE' ? rtrim(rtrim(number_format($c->valor, 2, '.', ''), '0'), '.').'%' : '$'.number_format($c->valor, 0, ',', '.');
      $btn = '<form method="POST" action="'.route('admin.cupones.toggle', $c).'">'.csrf_field().method_field('PATCH').'<button class="btn btn-soft mini" type="submit">'.($c->activo ? 'Apagar' : 'Encender').'</button></form>';
      return ['<strong>'.e($c->codigo).'</strong>', e($c->descripcion), $valor, $c->vigente_desde->format('d/m').' – '.$c->vigente_hasta->format('d/m/Y'), $estado, $btn];
    })->all();
  ?>
  <?php echo $__env->make('admin.components.TablaAdmin', ['columnas' => ['Código', 'Descripción', 'Valor', 'Vigencia', 'Estado', ''], 'filas' => $filas, 'vacio' => 'Aún no hay cupones.'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.LayoutAdministrador', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\simon\PanDas_V2\resources\views\admin\pages\CuponesAdministrador.blade.php ENDPATH**/ ?>